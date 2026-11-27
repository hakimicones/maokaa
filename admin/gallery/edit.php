<?php
// admin/gallery/edit.php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/upload.php';
require_once __DIR__ . '/../../app/models/Gallery.php';

requirePasswordChange();

$galleryModel = new Gallery($pdo);
$error = '';
$success = '';

$id = (int)($_GET['id'] ?? 0);
$album = $galleryModel->getById($id);
if (!$album) {
    header('Location: ' . BASE_URL . 'admin/dashboard.php?section=gallery');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token de sécurité invalide';
    } else {
        $action = $_POST['do'] ?? '';

        // ---- Action : mettre à jour l'album ----
        if ($action === 'update_album') {
            $data = [
                'title'  => trim($_POST['title'] ?? ''),
                'active' => isset($_POST['active']) ? 1 : 0,
                'position' => (int)($_POST['position'] ?? $album['position']),
            ];

            if (empty($data['title'])) {
                $error = 'Le titre est requis';
            } else {
                $coverPath = $album['cover_image'];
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
                    if ($galleryModel->update($id, $data)) {
                        $success = 'Galerie mise à jour';
                        $album = $galleryModel->getById($id);
                    } else {
                        $error = 'Erreur lors de la mise à jour';
                    }
                }
            }
        }

        // ---- Action : ajouter des images ----
        if ($action === 'add_images' && !empty($_FILES['images']['name'][0])) {
            $images = [];
            $uploadDir = __DIR__ . '/../../assets/images/gallery/' . $id . '/';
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
                        $images[] = 'assets/images/gallery/' . $id . '/' . $result['filename'];
                    }
                }
            }
            if (!empty($images)) {
                $galleryModel->addImages($id, $images);
                $success = count($images) . ' image(s) ajoutée(s)';
            } else {
                $error = 'Aucune image valide uploadée';
            }
        }

        // ---- Action : supprimer une image ----
        if ($action === 'delete_image') {
            $imageId = (int)($_POST['image_id'] ?? 0);
            if ($galleryModel->deleteImage($imageId)) {
                $success = 'Image supprimée';
            } else {
                $error = 'Erreur de suppression';
            }
        }

        // ---- Action : réordonner (up/down) ----
        if ($action === 'move_image') {
            $imageId = (int)($_POST['image_id'] ?? 0);
            $dir = $_POST['dir'] ?? '';
            $images = $galleryModel->getImages($id);
            $index = null;
            foreach ($images as $k => $img) {
                if ((int)$img['id'] === $imageId) { $index = $k; break; }
            }
            if ($index !== null) {
                $swapWith = $dir === 'up' ? $index - 1 : $index + 1;
                if ($swapWith >= 0 && $swapWith < count($images)) {
                    $galleryModel->setImagePosition($images[$index]['id'], (int)$images[$swapWith]['position'] ?: ($swapWith + 1));
                    $galleryModel->setImagePosition($images[$swapWith]['id'], (int)$images[$index]['position'] ?: ($index + 1));
                    // Si positions identiques (0), forcer la réécriture complète
                    if ((int)$images[$index]['position'] === (int)$images[$swapWith]['position']) {
                        $pos = 0;
                        $newOrder = $images;
                        $tmp = $newOrder[$index];
                        $newOrder[$index] = $newOrder[$swapWith];
                        $newOrder[$swapWith] = $tmp;
                        foreach ($newOrder as $img) {
                            $galleryModel->setImagePosition($img['id'], ++$pos);
                        }
                    }
                    $success = 'Ordre mis à jour';
                }
            }
        }
    }
}

$images = $galleryModel->getImages($id);
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la galerie - Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', sans-serif; }
        .form-card { background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,.06); margin-bottom: 24px; }
        .img-thumb { width: 100%; height: 140px; object-fit: cover; border-radius: 8px; }
        .img-actions { display: flex; gap: 6px; justify-content: center; margin-top: 8px; }
        .img-actions form { display: inline; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><?php echo htmlspecialchars($album['title']); ?></h2>
            <p class="text-muted mb-0"><?php echo count($images); ?> photo(s) — slug : <?php echo htmlspecialchars($album['slug']); ?></p>
        </div>
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php?section=gallery" class="btn btn-outline-secondary">Retour</a>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <!-- Informations de l'album -->
    <div class="form-card">
        <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Informations</h5>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="do" value="update_album">

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Titre <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="title" required maxlength="255" value="<?php echo htmlspecialchars($album['title']); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Position (ordre d'affichage)</label>
                    <input type="number" class="form-control" name="position" min="0" value="<?php echo (int)$album['position']; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Image de couverture</label>
                    <input type="file" class="form-control" name="cover" accept="image/*">
                    <div class="form-text">
                        Actuelle :
                        <?php if (!empty($album['cover_image'])): ?>
                        <img src="<?php echo BASE_URL . htmlspecialchars($album['cover_image']); ?>" alt="couverture" style="height:40px;border-radius:4px;" class="ms-1">
                        <?php else: ?>aucune<?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="active" name="active" <?php echo $album['active'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="active">Visible sur le site</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>

    <!-- Ajout d'images -->
    <div class="form-card">
        <h5 class="mb-3"><i class="fas fa-images me-2"></i>Ajouter des photos</h5>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="do" value="add_images">
            <div class="mb-3">
                <input type="file" class="form-control" name="images[]" accept="image/*" multiple required>
                <div class="form-text">Sélection multiple possible (Ctrl+clic).</div>
            </div>
            <button type="submit" class="btn btn-success"><i class="fas fa-plus me-1"></i>Ajouter</button>
        </form>
    </div>

    <!-- Liste des images -->
    <div class="form-card">
        <h5 class="mb-3"><i class="fas fa-list me-2"></i>Photos de l'album</h5>
        <?php if (empty($images)): ?>
        <p class="text-muted mb-0">Aucune photo dans cet album.</p>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($images as $k => $img): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <img src="<?php echo BASE_URL . htmlspecialchars($img['image']); ?>" alt="Photo <?php echo $k + 1; ?>" class="img-thumb">
                <div class="img-actions">
                    <?php if ($k > 0): ?>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="do" value="move_image">
                        <input type="hidden" name="image_id" value="<?php echo (int)$img['id']; ?>">
                        <input type="hidden" name="dir" value="up">
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Monter"><i class="fas fa-arrow-up"></i></button>
                    </form>
                    <?php endif; ?>
                    <?php if ($k < count($images) - 1): ?>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="do" value="move_image">
                        <input type="hidden" name="image_id" value="<?php echo (int)$img['id']; ?>">
                        <input type="hidden" name="dir" value="down">
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Descendre"><i class="fas fa-arrow-down"></i></button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" onsubmit="return confirm('Supprimer cette photo ?');">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="do" value="delete_image">
                        <input type="hidden" name="image_id" value="<?php echo (int)$img['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
