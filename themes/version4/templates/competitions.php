<?php
require_once dirname(__DIR__, 3) . '/includes/shortcodes.php';
require_once dirname(__DIR__, 3) . '/app/models/Competition.php';

$isAdmin = isLoggedIn();
$competitionId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$competitionModel = new Competition($pdo);

if ($competitionId > 0) {
    $competition = $competitionModel->getById($competitionId);
    if (!$competition) {
        http_response_code(404);
        include dirname(__DIR__, 3) . '/app/views/errors/404.php';
        exit;
    }
}

// Liste paginée
$perPage = 9;
$pageNum  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset   = ($pageNum - 1) * $perPage;
$totalCompetitions = (int)$competitionModel->count();
$totalPages = max(1, (int)ceil($totalCompetitions / $perPage));
if ($pageNum > $totalPages) { $pageNum = $totalPages; $offset = ($pageNum - 1) * $perPage; }
$allCompetitions = $competitionModel->getAll($perPage, $offset);
$types = $competitionModel->getTypes();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($competitionId > 0): ?>
    <title><?php echo htmlspecialchars($competition['title']); ?> — FATT</title>
    <meta name="description" content="<?php echo htmlspecialchars($competition['excerpt'] ?? ''); ?>">
    <?php else: ?>
    <title><?php echo htmlspecialchars($page['meta_title'] ?? 'Compétitions'); ?> — FATT</title>
    <meta name="description" content="<?php echo htmlspecialchars($page['meta_description'] ?? 'Compétitions de la Fédération Algérienne de Tennis de Table.'); ?>">
    <?php endif; ?>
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
    <?php if ($competitionId > 0): ?>
        <!-- ===== Détail d'une compétition ===== -->
        <section class="page-header">
            <div class="container">
                <h1><?php echo htmlspecialchars($competition['title']); ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>competition">Compétitions</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars(mb_substr($competition['title'], 0, 50)); ?></li>
                    </ol>
                </nav>
            </div>
        </section>
        <div class="container pb-5">
            <div class="row">
                <div class="col-lg-8">
                    <?php if ($isAdmin): ?>
                    <div class="d-flex gap-2 mb-4">
                        <a href="<?php echo BASE_URL; ?>admin/competitions/edit.php?id=<?php echo $competitionId; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit me-1"></i>Modifier
                        </a>
                        <a href="<?php echo BASE_URL; ?>admin/dashboard.php?section=competitions" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-cogs me-1"></i>Gérer les compétitions
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($competition['image'])): ?>
                    <img src="<?php echo BASE_URL . htmlspecialchars(ltrim($competition['image'], '/')); ?>" alt="<?php echo htmlspecialchars($competition['title']); ?>"
                         class="img-fluid rounded mb-4 w-100" style="max-height:420px;object-fit:cover;">
                    <?php endif; ?>

                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <?php if (!empty($competition['type'])): ?>
                        <span class="badge bg-secondary fs-6"><i class="fas fa-trophy me-1"></i><?php echo htmlspecialchars($competition['type']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($competition['lieu'])): ?>
                        <span class="text-muted"><i class="fas fa-location-dot me-1"></i><?php echo htmlspecialchars($competition['lieu']); ?></span>
                        <?php endif; ?>
                        <?php
                        $dd = $competition['date_debut'] ? date('d/m/Y', strtotime($competition['date_debut'])) : '';
                        $df = $competition['date_fin'] ? date('d/m/Y', strtotime($competition['date_fin'])) : '';
                        ?>
                        <?php if ($dd): ?>
                        <span class="text-muted"><i class="far fa-calendar-alt me-1"></i>
                            <?php echo ($df && $df !== $dd) ? $dd . ' → ' . $df : $dd; ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="h2 fw-bold mb-4"><?php echo htmlspecialchars($competition['title']); ?></h1>
                    <div class="article-content"><?php echo $competition['content'] ?? ''; ?></div>
                    <div class="mt-5">
                        <a href="<?php echo BASE_URL; ?>competition" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Toutes les compétitions
                        </a>
                    </div>
                </div>

                <aside class="col-lg-4">
                    <div class="sidebar mb-4">
                        <h4 class="sidebar-title">Prochaines compétitions</h4>
                        <ul class="sidebar-list">
                            <?php foreach ($competitionModel->getUpcoming(5) as $up): ?>
                            <li>
                                <a href="<?php echo BASE_URL; ?>competition?id=<?php echo (int)$up['id']; ?>"><?php echo htmlspecialchars($up['title']); ?></a>
                                <span class="date"><i class="far fa-calendar-alt me-1"></i><?php echo date('d/m/Y', strtotime($up['date_debut'] ?? 'now')); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    <?php else: ?>
        <!-- ===== Liste des compétitions ===== -->
        <section class="page-header">
            <div class="container">
                <h1><?php echo htmlspecialchars($page['title'] ?? 'Compétitions'); ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Compétitions</li>
                    </ol>
                </nav>
            </div>
        </section>
        <div class="container pb-5">
            <?php if ($isAdmin): ?>
            <div class="text-center mb-4">
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php?section=competitions" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-cogs me-1"></i>Gérer les compétitions
                </a>
            </div>
            <?php endif; ?>

            <?php if (!empty($allCompetitions)): ?>
            <div class="row g-4 mt-3">
                <?php foreach ($allCompetitions as $c): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="news-card card h-100">
                        <?php if (!empty($c['image'])): ?>
                        <img src="<?php echo BASE_URL . htmlspecialchars(ltrim($c['image'], '/')); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($c['title']); ?>">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <span class="card-category"><?php echo htmlspecialchars($c['type'] ?? 'Compétition'); ?></span>
                            <h5 class="card-title"><?php echo htmlspecialchars($c['title']); ?></h5>
                            <?php if (!empty($c['excerpt'])): ?>
                            <p class="card-text text-muted flex-grow-1"><?php echo htmlspecialchars($c['excerpt']); ?></p>
                            <?php endif; ?>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-location-dot me-1"></i><?php echo htmlspecialchars($c['lieu'] ?? '—'); ?>
                                <?php if (!empty($c['date_debut'])): ?>
                                &nbsp;·&nbsp;<i class="far fa-calendar-alt me-1"></i><?php echo date('d/m/Y', strtotime($c['date_debut'])); ?>
                                <?php endif; ?>
                            </p>
                            <a href="<?php echo BASE_URL; ?>competition?id=<?php echo (int)$c['id']; ?>" class="btn btn-outline-primary mt-auto">Détails</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
            <nav aria-label="Pagination des compétitions" class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo $pageNum <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo BASE_URL; ?>competition?page=<?php echo max(1, $pageNum - 1); ?>">&laquo;</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?php echo $p === $pageNum ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo BASE_URL; ?>competition?page=<?php echo $p; ?>"><?php echo $p; ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $pageNum >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo BASE_URL; ?>competition?page=<?php echo min($totalPages, $pageNum + 1); ?>">&raquo;</a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
            <?php else: ?>
            <p class="text-center text-muted py-5">Aucune compétition pour le moment.</p>
            <?php endif; ?>
        </div>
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
