<?php
require_once dirname(__DIR__, 3) . '/includes/shortcodes.php';
$isAdmin = isLoggedIn();
$pageTitle = htmlspecialchars($page['title'] ?? 'À propos', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1f3a54">
    <title><?php echo htmlspecialchars($page['meta_title'] ?? 'À propos — FATT'); ?> — FATT</title>
    <meta name="description" content="<?php echo htmlspecialchars($page['meta_description'] ?? 'Présentation de la Fédération Algérienne de Tennis de Table.'); ?>">
    <?php if ($isAdmin): ?>
    <meta name="csrf-token" content="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
    <meta name="page-slug"  content="<?php echo htmlspecialchars($page['slug'] ?? ''); ?>">
    <meta name="base-url"   content="<?php echo htmlspecialchars(BASE_URL); ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="<?php echo BASE_URL; ?>assets/css/style.css" rel="stylesheet">
    <link href="<?php echo theme_url('assets/css/theme.css'); ?>" rel="stylesheet">
    <?php if ($isAdmin): ?>
    <link href="<?php echo BASE_URL; ?>assets/css/inline-edit.css" rel="stylesheet">
    <?php endif; ?>
</head>
<body>
    <?php theme_partial('navbar'); ?>
    <main>
        <section class="page-header">
            <div class="container">
                <h1<?php if ($isAdmin): ?> data-inline-field="title"<?php endif; ?>><?php echo $pageTitle; ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $pageTitle; ?></li>
                    </ol>
                </nav>
            </div>
        </section>

        <div class="container pb-5">
            <div class="row g-4 mb-5">
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-number" data-count="15000" data-suffix="+">0</div>
                        <div class="stat-label">Licenciés</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="stat-number" data-count="48" data-suffix="">0</div>
                        <div class="stat-label">Wilayas</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-trophy"></i></div>
                        <div class="stat-number" data-count="200" data-suffix="+">0</div>
                        <div class="stat-label">Compétitions / an</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-medal"></i></div>
                        <div class="stat-number" data-count="60" data-suffix="+">0</div>
                        <div class="stat-label">Titres internationaux</div>
                    </div>
                </div>
            </div>

            <?php if (!empty($page['subtitle'])): ?>
            <p class="lead text-muted mb-4"<?php if ($isAdmin): ?> data-inline-field="subtitle"<?php endif; ?>><?php echo htmlspecialchars($page['subtitle'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <div class="page-content"<?php if ($isAdmin): ?> data-inline-field="body"<?php endif; ?>>
                <?php echo do_shortcode($page['body'] ?? '', $pdo); ?>
            </div>
        </div>
    </main>
    <?php theme_partial('footer'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
    <script src="<?php echo theme_url('assets/js/maokaa.js'); ?>"></script>
    <?php if ($isAdmin): ?>
    <script src="<?php echo BASE_URL; ?>assets/js/inline-edit.js"></script>
    <?php endif; ?>
</body>
</html>
