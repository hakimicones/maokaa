<?php
require_once __DIR__ . '/../includes/content.php';
$isAdmin = isLoggedIn();
$pageSlug = strtolower(trim((string)($page['slug'] ?? '')));
$pagePresets = [
    'fatt-presentation' => [
        'title' => 'Présentation',
        'heading' => 'Notre Histoire',
        'body' => '<p>La Fédération Algérienne de Tennis de Table (FATT) est l\'organisme chargé de promouvoir et de développer le tennis de table à travers le territoire national.</p><p>Créée en ..., la FATT a comme mission de structurer, coordonner et développer l\'activité du tennis de table en Algérie.</p>',
    ],
    'fatt-bureau' => [
        'title' => 'Bureau Exécutif',
        'heading' => 'L\'Équipe Directrice',
        'body' => '<p>Le bureau exécutif de la FATT est composé de : ...</p>',
    ],
    'fatt-palmares' => [
        'title' => 'Palmarès National et International',
        'heading' => 'Nos Réalisations',
        'body' => '<p>La FATT et ses joueurs ont obtenu de nombreux succès...</p>',
    ],
    'fatt-encadrement' => [
        'title' => 'Encadrement Technique',
        'heading' => 'Notre Staff',
        'body' => '<p>L\'équipe technique de la FATT est composée d\'entraîneurs qualifiés et d\'arbitres certifiés.</p>',
    ],
    'dtn' => [
        'title' => 'Direction Technique Nationale',
        'heading' => 'D.T.N',
        'body' => '<p>La Direction Technique Nationale est chargée de la formation et du développement des talents.</p>',
    ],
];
$preset = $pagePresets[$pageSlug] ?? [
    'title' => 'Page',
    'heading' => 'Information',
    'body' => 'Ce contenu peut être modifié depuis l\'administration.',
];
$storedTitle = trim((string)($page['title'] ?? ''));
$storedMetaTitle = trim((string)($page['meta_title'] ?? ''));
$storedMetaDescription = trim((string)($page['meta_description'] ?? ''));
$storedBody = trim((string)($page['body'] ?? ''));
$pageTitle = $storedTitle !== '' && !fatt_is_legacy_content($storedTitle) ? $storedTitle : $preset['title'];
$metaTitle = $storedMetaTitle !== '' && !fatt_is_legacy_content($storedMetaTitle) ? $storedMetaTitle : $pageTitle;
$metaDescription = $storedMetaDescription !== '' && !fatt_is_legacy_content($storedMetaDescription)
    ? $storedMetaDescription
    : 'Page Fédération Algérienne de Tennis de Table.';
$hasStarterBody = $storedBody === '' || fatt_is_legacy_content($storedBody);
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
    <meta name="page-slug" content="<?php echo htmlspecialchars($page['slug'] ?? ''); ?>">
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

    <main class="welcome-page">
        <!-- Page Header -->
        <section class="page-hero" style="height: 40vh; background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?php echo BASE_URL; ?>themes/fatt/assets/images/banner-accueil.jpg');">
            <div class="container">
                <h1><i class="fas fa-info-circle me-3"></i><?php echo htmlspecialchars($pageTitle); ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($pageTitle); ?></li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- Content Section -->
        <section class="py-5">
            <div class="container">
                <?php if ($hasStarterBody): ?>
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="section-title mb-4"><i class="fas fa-info-circle me-2"></i><?php echo htmlspecialchars($preset['heading']); ?></h2>
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <?php echo $preset['body']; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                    <?php echo do_shortcode($storedBody, $pdo); ?>
                <?php endif; ?>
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
