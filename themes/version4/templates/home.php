<?php
require_once dirname(__DIR__, 3) . '/includes/shortcodes.php';
require_once dirname(__DIR__, 3) . '/themes/version4/includes/content.php';
require_once dirname(__DIR__, 3) . '/app/models/News.php';
require_once dirname(__DIR__, 3) . '/app/models/Gallery.php';
require_once dirname(__DIR__, 3) . '/app/models/Partner.php';
if (!function_exists('get_setting')) {
    require_once dirname(__DIR__, 3) . '/includes/settings_helpers.php';
}

$isAdmin = isLoggedIn();

$heroTitle    = get_setting($pdo, 'fatt_hero_title', 'Fédération Algérienne de Tennis de Table');
$heroSubtitle = get_setting($pdo, 'fatt_hero_subtitle', 'Promotion et développement du tennis de table en Algérie — de la formation des jeunes à l\'élite internationale.');

$storedTitle    = trim((string)($page['title'] ?? ''));
$storedMetaTitle = trim((string)($page['meta_title'] ?? ''));
$storedMetaDesc  = trim((string)($page['meta_description'] ?? ''));
$pageBody        = trim((string)($page['body'] ?? ''));

$pageTitle   = $storedTitle !== '' && !fatt_is_legacy_content($storedTitle) ? $storedTitle : 'Fédération Algérienne de Tennis de Table';
$metaTitle   = $storedMetaTitle !== '' && !fatt_is_legacy_content($storedMetaTitle) ? $storedMetaTitle : $pageTitle;
$metaDesc    = $storedMetaDesc !== '' && !fatt_is_legacy_content($storedMetaDesc)
    ? $storedMetaDesc
    : 'Fédération Algérienne de Tennis de Table — Promotion et développement du tennis de table en Algérie.';

$hasBody     = $pageBody !== '' && !fatt_is_legacy_content($pageBody);

// Actualités : depuis la base, sinon contenu statique type FATT
$newsModel   = new News($pdo);
$newsItems   = $newsModel->getRecent(3);

// Galeries : derniers albums actifs du module Galeries
$galleryModel = new Gallery($pdo);
$homeGalleries = is_module_enabled('gallery') ? array_slice($galleryModel->getActive(), 0, 3) : [];

// Partenaires : module partenaires
$partnerModel = new Partner($pdo);
$partners     = is_module_enabled('partners') ? $partnerModel->getAll(true) : [];

$staticNews = [
    ['image' => 'news-1.jpg', 'category' => 'Actualité', 'title' => 'Nouveau championnat national U15', 'text' => 'La saison 2026-2027 débute avec le championnat national des moins de 15 ans du 15 au 20 novembre prochain.'],
    ['image' => 'news-2.jpg', 'category' => 'Équipe nationale', 'title' => 'Équipe nationale en stage de préparation', 'text' => 'L\'équipe nationale effectue un stage de préparation du 10 au 17 décembre à Alger en vue des prochaines compétitions internationales.'],
    ['image' => 'news-3.jpg', 'category' => 'Partenariat', 'title' => 'Nouveau partenariat avec la PTT', 'text' => 'La Fédération signe un accord de partenariat avec la Poste Télécommunications pour soutenir le développement du sport.'],
];

$staticGallery = [
    ['image' => 'galerie-1.jpg', 'title' => 'Entraînement national', 'text' => 'Séance d\'entraînement de l\'équipe nationale'],
    ['image' => 'galerie-2.jpg', 'title' => 'Championnat en cours', 'text' => 'Action lors d\'un match de championnat'],
    ['image' => 'galerie-3.jpg', 'title' => 'Remise de prix', 'text' => 'Cérémonie de remise de médailles'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1f3a54">
    <title><?php echo htmlspecialchars($metaTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDesc); ?>">
    <?php if ($isAdmin): ?>
    <meta name="csrf-token" content="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
    <meta name="page-slug"  content="<?php echo htmlspecialchars($page['slug'] ?? 'home'); ?>">
    <meta name="base-url"   content="<?php echo htmlspecialchars(BASE_URL); ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="<?php echo BASE_URL; ?>assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <link href="<?php echo theme_url('assets/css/theme.css'); ?>" rel="stylesheet">
    <?php if ($isAdmin): ?>
    <link href="<?php echo BASE_URL; ?>assets/css/inline-edit.css" rel="stylesheet">
    <?php endif; ?>
</head>
<body>
    <?php theme_partial('navbar'); ?>

    <?php if ($hasBody): ?>
    <main<?php if ($isAdmin): ?> data-inline-field="body"<?php endif; ?>>
        <?php echo do_shortcode($pageBody, $pdo); ?>
    </main>
    <?php else: ?>
    <main>
        <!-- HERO -->
        <section class="page-hero" aria-label="Présentation">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 mx-auto">
                        <h1<?php if ($isAdmin): ?> data-ie-setting="fatt_hero_title"<?php endif; ?>><i class="fas fa-table-tennis-paddle-ball me-2" aria-hidden="true"></i><?php echo htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
                        <p class="lead"<?php if ($isAdmin): ?> data-ie-setting="fatt_hero_subtitle"<?php endif; ?>><?php echo htmlspecialchars($heroSubtitle, ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="mt-4">
                            <a href="<?php echo BASE_URL; ?>contact" class="btn btn-primary btn-lg me-2">Nous contacter</a>
                            <a href="<?php echo BASE_URL; ?>news" class="btn btn-outline-light btn-lg">Nos actualités</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ACTUALITÉS -->
        <section class="py-5" style="background-color:#f8f9fa;">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title text-center"><i class="fas fa-newspaper me-2"></i>Actualités</h2>
                    </div>
                </div>
                <div class="row">
                    <?php if (!empty($newsItems)): ?>
                        <?php foreach ($newsItems as $a): ?>
                        <div class="col-md-4 mb-4">
                            <div class="news-card card h-100">
                                <?php if (!empty($a['image'])): ?>
                                <img src="<?php echo htmlspecialchars($a['image'], ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column">
                                    <span class="card-category">Actualité</span>
                                    <h5 class="card-title"><?php echo htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8'); ?></h5>
                                    <p class="card-text text-muted flex-grow-1"><?php echo htmlspecialchars(mb_strimwidth($a['excerpt'] ?? strip_tags($a['content'] ?? ''), 0, 120, '…'), ENT_QUOTES, 'UTF-8'); ?></p>
                                    <a href="<?php echo BASE_URL; ?>news?id=<?php echo (int)$a['id']; ?>" class="btn btn-outline-primary mt-auto">Lire plus</a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php foreach ($staticNews as $n): ?>
                        <div class="col-md-4 mb-4">
                            <div class="news-card card h-100">
                                <img src="<?php echo theme_url('assets/images/' . $n['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($n['title']); ?>">
                                <div class="card-body d-flex flex-column">
                                    <span class="card-category"><?php echo htmlspecialchars($n['category']); ?></span>
                                    <h5 class="card-title"><?php echo htmlspecialchars($n['title']); ?></h5>
                                    <p class="card-text text-muted flex-grow-1"><?php echo htmlspecialchars($n['text']); ?></p>
                                    <a href="<?php echo BASE_URL; ?>news" class="btn btn-outline-primary mt-auto">Lire plus</a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- COMPÉTITIONS -->
        <section class="py-5" style="background-color:#ffffff;">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title text-center"><i class="fas fa-trophy me-2"></i>Compétitions</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="competition-card card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-medal me-2" style="color:#96bf11;"></i>Championnat National</h5>
                                <p class="card-text text-muted">Du 15 au 20 novembre 2026, Alger accueille le championnat national senior et jeunes.</p>
                                <a href="<?php echo BASE_URL; ?>competition" class="btn btn-outline-primary">Voir détails</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="competition-card card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-map-marked-alt me-2" style="color:#96bf11;"></i>Championnat Régional</h5>
                                <p class="card-text text-muted">Les championnats régionaux se déroulent dans les wilayas du pays tout au long de l'année.</p>
                                <a href="<?php echo BASE_URL; ?>ligues" class="btn btn-outline-primary">Voir détails</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- GALERIE : albums du module Galeries -->
        <section class="py-5" style="background-color:#f8f9fa;">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title text-center"><i class="fas fa-images me-2"></i>Galerie</h2>
                    </div>
                </div>
                <div class="row">
                    <?php if (!empty($homeGalleries)): ?>
                        <?php foreach ($homeGalleries as $album): ?>
                        <div class="col-md-4 mb-4">
                            <a href="<?php echo BASE_URL; ?>galeries?id=<?php echo (int)$album['id']; ?>" class="d-block text-decoration-none gallery-item">
                                <img src="<?php echo BASE_URL . htmlspecialchars(ltrim($album['cover_image'] ?? 'themes/version4/assets/images/galerie-1.jpg', '/'), ENT_QUOTES, 'UTF-8'); ?>"
                                     alt="<?php echo htmlspecialchars($album['title'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="gallery-caption">
                                    <h4><?php echo htmlspecialchars($album['title'], ENT_QUOTES, 'UTF-8'); ?></h4>
                                    <p><i class="fas fa-images me-1"></i><?php echo (int)$album['nb_images']; ?> photo<?php echo ((int)$album['nb_images'] > 1 ? 's' : ''); ?></p>
                                </div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                        <div class="col-12 text-center">
                            <a href="<?php echo BASE_URL; ?>galeries" class="btn btn-outline-primary">Toutes les galeries <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($staticGallery as $g): ?>
                        <div class="col-md-4 mb-4">
                            <div class="gallery-item">
                                <img src="<?php echo theme_url('assets/images/' . $g['image']); ?>" alt="<?php echo htmlspecialchars($g['title']); ?>">
                                <div class="gallery-caption">
                                    <h4><?php echo htmlspecialchars($g['title']); ?></h4>
                                    <p><?php echo htmlspecialchars($g['text']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- SPONSORS & PARTENAIRES : module partenaires -->
        <section class="py-5" style="background-color:#1f3a54; color:#fff;">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title text-center" style="color:#fff;"><i class="fas fa-handshake me-2"></i>Sponsors &amp; Partenaires</h2>
                    </div>
                </div>
                <div class="row align-items-center justify-content-center text-center g-4">
                    <?php if (!empty($partners)): ?>
                        <?php foreach ($partners as $p): ?>
                        <div class="col-6 col-md-4 col-lg-2">
                            <?php if (!empty($p['website'])): ?>
                            <a href="<?php echo htmlspecialchars($p['website'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" title="<?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php endif; ?>
                            <?php if (!empty($p['logo'])): ?>
                            <img src="<?php echo BASE_URL . htmlspecialchars(ltrim($p['logo'], '/'), ENT_QUOTES, 'UTF-8'); ?>"
                                 alt="<?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?>" class="sponsor-logo img-fluid" style="background:#fff;border-radius:8px;padding:6px;">
                            <?php else: ?>
                            <span class="text-white fw-bold"><?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($p['website'])): ?>
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <div class="col-6 col-md-4 col-lg-2">
                            <img src="<?php echo theme_url('assets/images/sponsor' . $i . '.png'); ?>" alt="Sponsor <?php echo $i; ?>" class="sponsor-logo img-fluid">
                        </div>
                        <?php endfor; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    <?php endif; ?>

    <?php theme_partial('footer'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
    <script src="<?php echo theme_url('assets/js/maokaa.js'); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.splide:not(.is-initialized)').forEach(function (el) {
            if (el.classList.contains('brands-carousel')) {
                new Splide(el, {
                    type: 'loop', perPage: 5, perMove: 1, autoplay: true,
                    interval: 3000, pauseOnHover: true, gap: '24px',
                    breakpoints: { 992: { perPage: 3 }, 576: { perPage: 2 } },
                    pagination: false, arrows: true
                }).mount();
            } else {
                new Splide(el, {
                    type: 'fade', autoplay: true, interval: 4000,
                    pauseOnHover: true, rewind: true, cover: true, heightRatio: 0.4
                }).mount();
            }
        });
    });
    </script>
    <?php if ($isAdmin): ?>
    <script src="<?php echo BASE_URL; ?>assets/js/inline-edit.js"></script>
    <?php endif; ?>
</body>
</html>
