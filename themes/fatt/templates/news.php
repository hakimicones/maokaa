<?php
require_once __DIR__ . '/../includes/content.php';
$isAdmin = isLoggedIn();
$storedTitle = trim((string)($page['title'] ?? ''));
$storedMetaTitle = trim((string)($page['meta_title'] ?? ''));
$storedMetaDescription = trim((string)($page['meta_description'] ?? ''));
$pageBody = trim((string)($page['body'] ?? ''));
$hasLegacyTitle = fatt_is_legacy_content($storedTitle);
$hasLegacyBody = fatt_is_legacy_content($pageBody);
$pageTitle = $storedTitle !== '' && !$hasLegacyTitle ? $storedTitle : 'Actualités';
$metaTitle = $storedMetaTitle !== '' && !fatt_is_legacy_content($storedMetaTitle)
    ? $storedMetaTitle
    : $pageTitle;
$metaDescription = $storedMetaDescription !== '' && !fatt_is_legacy_content($storedMetaDescription)
    ? $storedMetaDescription
    : 'Toutes les actualités de la Fédération Algérienne de Tennis de Table.';
?>

<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($metaTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <?php if ($isAdmin): ?>
    <meta name="csrf-token" content="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
    <meta name="page-slug" content="<?php echo htmlspecialchars($page['slug'] ?? 'news'); ?>">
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

    <main>
        <!-- Hero Section -->
        <section class="page-hero" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?php echo BASE_URL; ?>themes/fatt/assets/images/banner-accueil.jpg'); height: 40vh; margin-top: 56px;">
            <div class="container">
                <h1><i class="fas fa-newspaper me-3"></i><?php echo htmlspecialchars($pageTitle); ?></h1>
            </div>
        </section>

        <!-- Breadcrumb -->
        <section class="breadcrumb-section" style="background-color: white; padding: 1rem 0; border-bottom: 1px solid #e9ecef;">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Actualités</li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- Main Content -->
        <section class="py-5">
            <div class="container">
                <div class="row">
                    <!-- Content Left -->
                    <div class="col-md-8">
                        <h2 class="mb-4" style="color: #2c3e50; font-weight: 600;">Toutes les actualités</h2>

                        <?php
                        // List news items - to be connected to database
                        $newsItems = [
                            [
                                'title' => 'Nouveau championnat national U15',
                                'date' => '10 Novembre 2026',
                                'image' => 'news-1.jpg',
                                'content' => 'La saison 2026-2027 débute avec le championnat national des moins de 15 ans du 15 au 20 novembre prochain. Les jeunes talents du tennis de table algérien se réunissent pour cette compétition majeure qui promet d\'être passionnante.',
                                'link' => 'actualites/nouveau-championnat-u15',
                            ],
                            [
                                'title' => 'Équipe nationale en stage de préparation',
                                'date' => '8 Novembre 2026',
                                'image' => 'news-2.jpg',
                                'content' => 'L\'équipe nationale algérienne de tennis de table effectue un stage intensif de préparation du 10 au 17 décembre à Alger. Ce stage vise à préparer les athlètes aux prochaines compétitions internationales prévues pour 2027.',
                                'link' => 'actualites/equipe-nationale-stage',
                            ],
                            [
                                'title' => 'Nouveau partenariat avec la PTT',
                                'date' => '5 Novembre 2026',
                                'image' => 'news-3.jpg',
                                'content' => 'La Fédération Algérienne de Tennis de Table signe un accord de partenariat stratégique avec la Poste Télécommunications et Technologies. Ce partenariat vise à soutenir le développement et la promotion du tennis de table en Algérie.',
                                'link' => 'actualites/partenariat-ptt',
                            ],
                            [
                                'title' => 'Résultats du tournoi régional d\'Oran',
                                'date' => '1er Novembre 2026',
                                'image' => 'news-1.jpg',
                                'content' => 'Le tournoi régional d\'Oran s\'est terminé avec de belles performances de nos jeunes talents. Découvrez les résultats complets et les prochaines étapes du championnat régional.',
                                'link' => 'actualites/tournoi-oran',
                            ],
                        ];

                        foreach ($newsItems as $news): ?>
                        <div class="news-card mb-4">
                            <div class="row no-gutters">
                                <div class="col-md-4">
                                    <img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/<?php echo $news['image']; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <span class="card-date"><i class="far fa-calendar-alt me-2"></i><?php echo $news['date']; ?></span>
                                        <h3 class="card-title">
                                            <a href="<?php echo BASE_URL; ?><?php echo $news['link']; ?>"><?php echo htmlspecialchars($news['title']); ?></a>
                                        </h3>
                                        <p class="card-text"><?php echo htmlspecialchars($news['content']); ?></p>
                                        <a href="<?php echo BASE_URL; ?><?php echo $news['link']; ?>" class="btn btn-primary btn-sm">Lire la suite</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <!-- Pagination -->
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">Précédent</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">Suivant</a></li>
                            </ul>
                        </nav>
                    </div>

                    <!-- Sidebar Right -->
                    <div class="col-md-4">
                        <!-- Recent News Widget -->
                        <div class="sidebar mb-4">
                            <h4 class="sidebar-title"><i class="fas fa-clock me-2"></i>Actualités récentes</h4>
                            <ul class="sidebar-list">
                                <li>
                                    <a href="#">Nouveau championnat national U15</a>
                                    <span class="date">10 Nov 2026</span>
                                </li>
                                <li>
                                    <a href="#">Équipe nationale en stage</a>
                                    <span class="date">8 Nov 2026</span>
                                </li>
                                <li>
                                    <a href="#">Partenariat avec la PTT</a>
                                    <span class="date">5 Nov 2026</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Competitions Widget -->
                        <div class="sidebar mb-4">
                            <h4 class="sidebar-title"><i class="fas fa-trophy me-2"></i>Prochaines compétitions</h4>
                            <ul class="sidebar-list">
                                <li>
                                    <a href="#">Championnat National U15</a>
                                    <span class="date">15-20 Nov 2026 - Alger</span>
                                </li>
                                <li>
                                    <a href="#">Tournoi Régional Est</a>
                                    <span class="date">25-28 Nov 2026 - Constantine</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Newsletter Widget -->
                        <div class="sidebar">
                            <h4 class="sidebar-title"><i class="fas fa-envelope me-2"></i>Newsletter</h4>
                            <p class="text-muted small mb-3">Recevez les dernières actualités de la FATT directement dans votre boîte mail.</p>
                            <form>
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="Votre email" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">S'inscrire</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
