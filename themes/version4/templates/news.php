<?php
require_once dirname(__DIR__, 3) . '/includes/shortcodes.php';
require_once dirname(__DIR__, 3) . '/app/models/News.php';

$isAdmin  = isLoggedIn();
$newsId   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$newsModel = new News($pdo);

// ---- Article détaillé (?id=N) ----
if ($newsId > 0) {
    $article = $newsModel->getById($newsId);
    if (!$article) {
        http_response_code(404);
        include dirname(__DIR__, 3) . '/app/views/errors/404.php';
        exit;
    }
}

// ---- Liste paginée ----
$perPage = 9;
$pageNum  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset   = ($pageNum - 1) * $perPage;
$totalNews   = (int)$newsModel->count();
$totalPages   = max(1, (int)ceil($totalNews / $perPage));
if ($pageNum > $totalPages) { $pageNum = $totalPages; $offset = ($pageNum - 1) * $perPage; }
$allNews = $newsModel->getAll($perPage, $offset);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($newsId > 0): ?>
    <title><?php echo htmlspecialchars($article['title']); ?> — FATT</title>
    <meta name="description" content="<?php echo htmlspecialchars(mb_substr(strip_tags($article['content'] ?? $article['excerpt'] ?? ''), 0, 160)); ?>">
    <?php else: ?>
    <title><?php echo htmlspecialchars($page['meta_title'] ?? $page['title'] ?? 'Actualités'); ?> — FATT</title>
    <meta name="description" content="<?php echo htmlspecialchars($page['meta_description'] ?? ''); ?>">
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <link href="<?php echo theme_url('assets/css/theme.css'); ?>" rel="stylesheet">
    <?php if ($isAdmin): ?>
    <link href="<?php echo BASE_URL; ?>assets/css/inline-edit.css" rel="stylesheet">
    <?php endif; ?>
</head>
<body>
    <?php theme_partial('navbar'); ?>
    <main>
    <?php if ($newsId > 0): ?>
        <!-- ===== Article détaillé ===== -->
        <section class="page-header">
            <div class="container">
                <h1><?php echo htmlspecialchars($article['title']); ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>news">Actualités</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars(mb_substr($article['title'], 0, 50)); ?></li>
                    </ol>
                </nav>
            </div>
        </section>
        <div class="container pb-5">
            <div class="row">
                <div class="col-lg-8">
                    <?php if ($isAdmin): ?>
                    <div class="d-flex gap-2 mb-4">
                        <a href="<?php echo BASE_URL; ?>admin/news/edit.php?id=<?php echo $newsId; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit me-1"></i>Modifier cet article
                        </a>
                        <a href="<?php echo BASE_URL; ?>admin/dashboard.php?section=news" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-cogs me-1"></i>Gérer les actualités
                        </a>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($article['image'])): ?>
                    <img src="<?php echo htmlspecialchars($article['image']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>"
                         class="img-fluid rounded mb-4 w-100" style="max-height:420px;object-fit:cover;">
                    <?php endif; ?>
                    <p class="text-muted small mb-2">
                        <i class="far fa-calendar-alt me-1"></i><?php echo date('d/m/Y', strtotime($article['published_at'] ?? 'now')); ?>
                    </p>
                    <h1 class="h2 fw-bold mb-4"><?php echo htmlspecialchars($article['title']); ?></h1>
                    <div class="article-content"><?php echo $article['content'] ?? ''; ?></div>
                    <div class="mt-5">
                        <a href="<?php echo BASE_URL; ?>news" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Retour aux actualités
                        </a>
                    </div>
                </div>

                <!-- Sidebar : dernières actualités -->
                <aside class="col-lg-4">
                    <div class="sidebar mb-4">
                        <h4 class="sidebar-title">Actualités récentes</h4>
                        <ul class="sidebar-list">
                            <?php foreach ($newsModel->getRecent(5) as $recent): ?>
                            <li>
                                <a href="<?php echo BASE_URL; ?>news?id=<?php echo (int)$recent['id']; ?>"><?php echo htmlspecialchars($recent['title']); ?></a>
                                <span class="date"><i class="far fa-calendar-alt me-1"></i><?php echo date('d/m/Y', strtotime($recent['published_at'] ?? 'now')); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    <?php else: ?>
        <!-- ===== Liste des actualités ===== -->
        <section class="page-header">
            <div class="container">
                <h1><?php echo htmlspecialchars($page['title'] ?? 'Actualités'); ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Actualités</li>
                    </ol>
                </nav>
            </div>
        </section>
        <div class="container pb-5">
            <?php if (!empty($page['subtitle'])): ?>
            <p class="lead text-muted"><?php echo htmlspecialchars($page['subtitle']); ?></p>
            <?php endif; ?>
            <?php if ($isAdmin): ?>
            <div class="text-center mb-4">
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php?section=news" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-cogs me-1"></i>Gérer les actualités
                </a>
            </div>
            <?php endif; ?>
            <?php if (!empty($allNews)): ?>
            <div class="row g-4 mt-3">
                <?php foreach ($allNews as $a): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="news-card card h-100">
                        <?php if (!empty($a['image'])): ?>
                        <img src="<?php echo htmlspecialchars($a['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($a['title']); ?>">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <span class="card-category">Actualité</span>
                            <p class="text-muted small mb-2"><i class="far fa-calendar-alt me-1"></i><?php echo date('d/m/Y', strtotime($a['published_at'] ?? 'now')); ?></p>
                            <h5 class="card-title"><?php echo htmlspecialchars($a['title']); ?></h5>
                            <?php if (!empty($a['excerpt'])): ?>
                            <p class="card-text text-muted flex-grow-1"><?php echo htmlspecialchars($a['excerpt']); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo BASE_URL; ?>news?id=<?php echo (int)$a['id']; ?>" class="btn btn-outline-primary mt-auto">Lire la suite</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav aria-label="Pagination des actualités" class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo $pageNum <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo BASE_URL; ?>news?page=<?php echo max(1, $pageNum - 1); ?>" aria-label="Page précédente">&laquo;</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?php echo $p === $pageNum ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo BASE_URL; ?>news?page=<?php echo $p; ?>"><?php echo $p; ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $pageNum >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo BASE_URL; ?>news?page=<?php echo min($totalPages, $pageNum + 1); ?>" aria-label="Page suivante">&raquo;</a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
            <?php else: ?>
            <p class="text-center text-muted py-5">Aucune actualité pour le moment.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    </main>
    <?php theme_partial('footer'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
    <script src="<?php echo theme_url('assets/js/maokaa.js'); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.splide:not(.is-initialized)').forEach(function (el) {
            new Splide(el, {
                type: 'fade', autoplay: true, interval: 4000,
                pauseOnHover: true, rewind: true, cover: true, heightRatio: 0.4
            }).mount();
        });
    });
    </script>
    <?php if ($isAdmin): ?>
    <script src="<?php echo BASE_URL; ?>assets/js/inline-edit.js"></script>
    <?php endif; ?>
</body>
</html>
