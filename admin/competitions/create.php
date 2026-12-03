<?php
// admin/competitions/create.php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/upload.php';
require_once __DIR__ . '/../../app/models/Competition.php';

requirePasswordChange();

$competitionModel = new Competition($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token de sécurité invalide';
    } else {
        $data = [
            'title'      => trim($_POST['title'] ?? ''),
            'excerpt'    => trim($_POST['excerpt'] ?? ''),
            'content'    => $_POST['content'] ?? '',
            'type'       => trim($_POST['type'] ?? ''),
            'lieu'       => trim($_POST['lieu'] ?? ''),
            'date_debut' => $_POST['date_debut'] ?: null,
            'date_fin'   => $_POST['date_fin'] ?: null,
            'status'     => $_POST['status'] ?? 'draft',
            'author_id'  => $_SESSION['admin_id'] ?? null,
        ];

        if (empty($data['title'])) {
            $error = 'Le titre est requis';
        } else {
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $uploadDir = __DIR__ . '/../../assets/images/competitions/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $result = upload_image($_FILES['image'], $uploadDir, 'competition');
                if (isset($result['error'])) {
                    $error = $result['error'];
                } else {
                    $imagePath = 'assets/images/competitions/' . $result['filename'];
                }
            }

            if (empty($error)) {
                $data['image'] = $imagePath;
                if ($competitionModel->create($data)) {
                    setFlash('success', 'Compétition créée avec succès');
                    header('Location: ' . BASE_URL . 'admin/dashboard.php?section=competitions');
                    exit;
                }
                $error = 'Erreur lors de la création de la compétition';
            }
        }
    }
}

$csrfToken = generateCSRFToken();
$types = $competitionModel->getTypes();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une compétition - Administrator</title>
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
            <h2 class="mb-1">Ajouter une compétition</h2>
            <p class="text-muted mb-0">Nouvelle compétition de la saison.</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php?section=competitions" class="btn btn-outline-secondary">Retour</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

            <div class="mb-3">
                <label class="form-label">Titre *</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Type / catégorie</label>
                    <input type="text" name="type" class="form-control" list="types-list" placeholder="ex. Open Fédéral">
                    <datalist id="types-list">
                        <?php foreach ($types as $t): ?>
                        <option value="<?php echo htmlspecialchars($t); ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Lieu</label>
                    <input type="text" name="lieu" class="form-control" placeholder="ex. Alger, Salle OMS">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date de début</label>
                    <input type="date" name="date_debut" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date de fin</label>
                    <input type="date" name="date_fin" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Extrait</label>
                <textarea name="excerpt" rows="3" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="content" rows="8" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Affiche / image</label>
                <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
            </div>

            <div class="mb-3">
                <label class="form-label">Statut</label>
                <select name="status" class="form-select">
                    <option value="draft">Brouillon</option>
                    <option value="published">Publié</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Créer la compétition</button>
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
