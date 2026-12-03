<?php
// admin/news/edit.php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/upload.php';
require_once __DIR__ . '/../../app/models/News.php';

requirePasswordChange();

$newsModel = new News($pdo);
$newsId = (int)($_GET['id'] ?? 0);
// Utilise getByIdAdmin() pour pouvoir éditer les brouillons (getById()
// filtre sur status='published' et renverrait "introuvable" pour un brouillon).
$article = $newsModel->getByIdAdmin($newsId);

if (!$article) {
    http_response_code(404);
    echo '<h1>Actualité introuvable</h1>';
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token de sécurité invalide';
    } else {
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'excerpt' => trim($_POST['excerpt'] ?? ''),
            'content' => $_POST['content'] ?? '',
            'status' => $_POST['status'] ?? 'draft',
        ];

        if (empty($data['title'])) {
            $error = 'Le titre est requis';
        } else {
            $data['image'] = $article['image'] ?? null;
            if (!empty($_FILES['image']['name'])) {
                $result = upload_image($_FILES['image'], __DIR__ . '/../../assets/images/news/', 'news');
                if (isset($result['error'])) {
                    $error = $result['error'];
                } else {
                    $data['image'] = 'assets/images/news/' . $result['filename'];
                }
            }

            if (empty($error)) {
                if ($newsModel->update($newsId, $data)) {
                    setFlash('success', 'Actualité mise à jour avec succès');
                    header('Location: ' . BASE_URL . 'admin/dashboard.php?section=news');
                    exit;
                }
                $error = 'Erreur lors de la mise à jour de l\'actualité';
            }
        }
    }
}

$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une actualité - Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', sans-serif; }
        .form-card { background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,.06); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Modifier une actualité</h2>
            <p class="text-muted mb-0">Mettez à jour le contenu de l’article.</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php?section=news" class="btn btn-outline-secondary">Retour</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <div class="mb-3">
                <label class="form-label">Titre *</label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($article['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Extrait</label>
                <textarea name="excerpt" rows="3" class="form-control"><?php echo htmlspecialchars($article['excerpt'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Contenu</label>
                <textarea name="content" rows="8" class="form-control"><?php echo htmlspecialchars($article['content'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Nouvelle image</label>
                <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
                <?php if (!empty($article['image'])): ?>
                    <?php
                    // Chemin relatif ("assets/images/news/...") -> préfixer BASE_URL.
                    // Sinon le navigateur le résout contre admin/news/ et produit un 404.
                    $img = $article['image'];
                    if (!preg_match('#^(https?:)?//|^/#', $img)) {
                        $img = BASE_URL . ltrim($img, '/');
                    }
                    ?>
                    <div class="mt-2"><img src="<?php echo htmlspecialchars($img); ?>" style="max-width: 220px; border-radius: 8px;"></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label class="form-label">Statut</label>
                <select name="status" class="form-select">
                    <option value="draft" <?php echo $article['status'] === 'draft' ? 'selected' : ''; ?>>Brouillon</option>
                    <option value="published" <?php echo $article['status'] === 'published' ? 'selected' : ''; ?>>Publié</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>
</div>
<script>
    window.newsEditorBaseUrl = <?php echo json_encode(BASE_URL); ?>;
    window.newsEditorCsrf    = <?php echo json_encode($csrfToken); ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.4/tinymce.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/js/news-wysiwyg.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        initNewsEditor('textarea[name="content"]');
    });
</script>
</body>
</html>
