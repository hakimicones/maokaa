<?php
// admin/gallery/create.php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/upload.php';
require_once __DIR__ . '/../../app/models/Gallery.php';

requirePasswordChange();

$galleryModel = new Gallery($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token de sécurité invalide';
    } else {
        $data = [
            'title'   => trim($_POST['title'] ?? ''),
            'active'  => isset($_POST['active']) ? 1 : 0,
        ];

        if (empty($data['title'])) {
            $error = 'Le titre est requis';
        } else {
            // Couverture uploadée
            $coverPath = null;
            if (!empty($_FILES['cover']['name'])) {
                $uploadDir = __DIR__ . '/../../assets/images/gallery/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $result = upload_image($_FILES['cover'], $uploadDir, 'gallery');
                if (isset($result['error'])) {
                    $error = $result['error'];
                } else {
                    $coverPath = 'assets/images/gallery/' . $result['filename'];
                }
            }

            if (empty($error)) {
                $data['cover_image'] = $coverPath;
                $albumId = $galleryModel->create($data);
                if ($albumId) {
                    // Images multiples optionnelles
                    if (!empty($_FILES['images']['name'][0])) {
                        $images = [];
                        $uploadDir = __DIR__ . '/../../assets/images/gallery/' . $albumId . '/';
                        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                        $count = count($_FILES['images']['name']);
                        for ($i = 0; $i < $count; $i++) {
                            if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                                $file = [
                                    'name'     => $_FILES['images']['name'][$i],
                                    'type'     => $_FILES['images']['type'][$i],
                                    'tmp_name' => $_FILES['images']['tmp_name'][$i],
                                    'error'    => $_FILES['images']['error'][$i],
                                    'size'     => $_FILES['images']['size'][$i],
                                ];
                                $result = upload_image($file, $uploadDir, 'gallery');
                                if (!isset($result['error'])) {
                                    $images[] = 'assets/images/gallery/' . $albumId . '/' . $result['filename'];
                                }
                            }
                        }
                        if (!empty($images)) {
                            $galleryModel->addImages($albumId, $images);
                            // Première image comme couverture si pas de couverture choisie
                            if (empty($data['cover_image'])) {
                                $galleryModel->update($albumId, [
                                    'title'       => $data['title'],
                                    'cover_image' => $images[0],
                                    'position'    => $galleryModel->getById($albumId)['position'],
                                    'active'      => $data['active'],
                                ]);
                            }
                        }
                    }

                    setFlash('success', 'Galerie créée avec succès');
                    header('Location: ' . BASE_URL . 'admin/dashboard.php?section=gallery');
                    exit;
                }
                $error = 'Erreur lors de la création de la galerie';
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
    <title>Créer une galerie - Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', sans-serif; }
        .form-card { background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,.06); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Créer une galerie</h2>
            <p class="text-muted mb-0">Nouvel album photo.</p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php?section=gallery" class="btn btn-outline-secondary">Retour</a>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="mb-3">
                <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" required maxlength="255">
            </div>

            <div class="mb-3">
                <label for="cover" class="form-label">Image de couverture</label>
                <input type="file" class="form-control" id="cover" name="cover" accept="image/*">
                <div class="form-text">Si vide, la première image de l'album sera utilisée.</div>
            </div>

            <div class="mb-3">
                <label for="images" class="form-label">Photos de l'album (multiples)</label>
                <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
                <div class="form-text">Vous pourrez en ajouter d'autres après la création.</div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="active" name="active" checked>
                <label class="form-check-label" for="active">Galerie visible sur le site</label>
            </div>

            <button type="submit" class="btn btn-primary">Créer la galerie</button>
        </form>
    </div>
</div>
</body>
</html>
