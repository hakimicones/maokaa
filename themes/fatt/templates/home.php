<?php
require_once __DIR__ . '/../includes/content.php';
$isAdmin = isLoggedIn();
$storedTitle = trim((string)($page['title'] ?? ''));
$storedMetaTitle = trim((string)($page['meta_title'] ?? ''));
$storedMetaDescription = trim((string)($page['meta_description'] ?? ''));
$pageBody = trim((string)($page['body'] ?? ''));
$hasLegacyTitle = fatt_is_legacy_content($storedTitle);
$hasLegacyBody = fatt_is_legacy_content($pageBody);
$pageTitle = $storedTitle !== '' && !$hasLegacyTitle ? $storedTitle : 'Fédération Algérienne de Tennis de Table';
$metaTitle = $storedMetaTitle !== '' && !fatt_is_legacy_content($storedMetaTitle)
    ? $storedMetaTitle
    : $pageTitle;
$metaDescription = $storedMetaDescription !== '' && !fatt_is_legacy_content($storedMetaDescription)
    ? $storedMetaDescription
    : 'Promotion et développement du tennis de table en Algérie.';
?>

<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2c3e50">
    <title><?php echo htmlspecialchars($metaTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <?php if ($isAdmin): ?>
    <meta name="csrf-token" content="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
    <meta name="page-slug" content="<?php echo htmlspecialchars($page['slug'] ?? 'home'); ?>">
    <meta name="base-url" content="<?php echo htmlspecialchars(BASE_URL); ?>">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>assets/css/style.css" rel="stylesheet">
    <link href="<?php echo theme_url('assets/css/theme.css'); ?>" rel="stylesheet">
    <?php if ($isAdmin): ?>
    <link href="<?php echo BASE_URL; ?>assets/css/inline-edit.css" rel="stylesheet">
    <?php endif; ?>
</head>
<body>
    <?php theme_partial('navbar'); ?>

    <main id="bienvenue" class="welcome-home"<?php if ($isAdmin): ?> data-inline-field="body"<?php endif; ?>>
        <?php if ($pageBody !== '' && !$hasLegacyBody): ?>
            <?php echo do_shortcode($pageBody, $pdo); ?>
        <?php else: ?>
            <!-- Hero Section -->
            <section class="page-hero">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="display-4 mb-3"><i class="fas fa-table-tennis me-2"></i> <?php echo htmlspecialchars($pageTitle); ?></h1>
                            <p class="lead">Promotion et développement du tennis de table en Algérie</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section Actualités -->
            <section class="py-5" style="background-color: #f8f9fa;">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center mb-5">
                            <h2 class="section-title"><i class="fas fa-newspaper me-2"></i> Actualités</h2>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 news-card">
                                <img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/news-1.jpg" class="card-img-top" alt="Actualité 1">
                                <div class="card-body">
                                    <div class="card-category">Actualité</div>
                                    <h5 class="card-title">Nouveau championnat national U15</h5>
                                    <p class="card-text">La saison 2026-2027 débute avec le championnat national des moins de 15 ans du 15 au 20 novembre prochain.</p>
                                    <a href="<?php echo BASE_URL; ?>actualites" class="btn btn-primary stretched-link">Lire plus</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 news-card">
                                <img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/news-2.jpg" class="card-img-top" alt="Actualité 2">
                                <div class="card-body">
                                    <div class="card-category">Actualité</div>
                                    <h5 class="card-title">Équipe nationale en stage de préparation</h5>
                                    <p class="card-text">L'équipe nationale effectue un stage de préparation du 10 au 17 décembre à Alger.</p>
                                    <a href="<?php echo BASE_URL; ?>actualites" class="btn btn-primary stretched-link">Lire plus</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 news-card">
                                <img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/news-3.jpg" class="card-img-top" alt="Actualité 3">
                                <div class="card-body">
                                    <div class="card-category">Actualité</div>
                                    <h5 class="card-title">Nouveau partenariat avec la PTT</h5>
                                    <p class="card-text">La Fédération signe un accord de partenariat avec la Poste Télécommunications.</p>
                                    <a href="<?php echo BASE_URL; ?>actualites" class="btn btn-primary stretched-link">Lire plus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section Compétitions -->
            <section class="py-5" style="background-color: white;">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center mb-5">
                            <h2 class="section-title"><i class="fas fa-trophy me-2"></i> Compétitions</h2>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 competition-card">
                                <div class="card-body">
                                    <h5 class="card-title">Championnat National</h5>
                                    <p class="card-text">Du 15 au 20 novembre 2026, Alger accueille le championnat national senior et jeunes.</p>
                                    <a href="<?php echo BASE_URL; ?>competitions" class="btn btn-primary">Voir détails</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 competition-card">
                                <div class="card-body">
                                    <h5 class="card-title">Championnat Régional</h5>
                                    <p class="card-text">Les championnats régionaux se déroulent dans les wilayas du pays tout au long de l'année.</p>
                                    <a href="<?php echo BASE_URL; ?>competitions" class="btn btn-primary">Voir détails</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section Galerie -->
            <section class="py-5" style="background-color: #f8f9fa;">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center mb-5">
                            <h2 class="section-title"><i class="fas fa-images me-2"></i> Galerie</h2>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="gallery-item">
                                <img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/galerie-1.jpg" alt="Galerie 1">
                                <div class="gallery-caption">
                                    <h4>Entraînement national</h4>
                                    <p>Séance d'entraînement de l'équipe nationale</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="gallery-item">
                                <img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/galerie-2.jpg" alt="Galerie 2">
                                <div class="gallery-caption">
                                    <h4>Championnat en cours</h4>
                                    <p>Action lors d'un match de championnat</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="gallery-item">
                                <img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/galerie-3.jpg" alt="Galerie 3">
                                <div class="gallery-caption">
                                    <h4>Remise de prix</h4>
                                    <p>Cérémonie de remise de médailles</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section Sponsors -->
            <section class="py-5" style="background-color: #343a40; color: white;">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center mb-5">
                            <h2 class="section-title"><i class="fas fa-hand-holding-usd me-2"></i> Sponsors & Partenaires</h2>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2 mb-3 text-center"><img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/sponsor1.png" alt="Sponsor 1" class="img-fluid sponsor-logo"></div>
                        <div class="col-md-2 mb-3 text-center"><img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/sponsor2.png" alt="Sponsor 2" class="img-fluid sponsor-logo"></div>
                        <div class="col-md-2 mb-3 text-center"><img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/sponsor3.png" alt="Sponsor 3" class="img-fluid sponsor-logo"></div>
                        <div class="col-md-2 mb-3 text-center"><img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/sponsor4.png" alt="Sponsor 4" class="img-fluid sponsor-logo"></div>
                        <div class="col-md-2 mb-3 text-center"><img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/sponsor5.png" alt="Sponsor 5" class="img-fluid sponsor-logo"></div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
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
