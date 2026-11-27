<?php
if (!function_exists('get_setting')) {
    require_once dirname(__DIR__, 3) . '/includes/settings_helpers.php';
}

require_once dirname(__DIR__, 3) . '/app/models/Menu.php';

// Définition de la fonction helper avant utilisation
if (!function_exists('fatt_menu_url')) {
    function fatt_menu_url(string $url): string {
        if ($url === '') return BASE_URL;
        if ($url === '#') return '#';
        if (preg_match('#^(https?://|//|mailto:|tel:)#i', $url)) return $url;
        return BASE_URL . ltrim($url, '/');
    }
}

$menuModel  = new Menu($pdo);
$mainMenu   = $menuModel->getByName('main');
$menuItems  = $mainMenu ? $menuModel->getItemsWithChildren($mainMenu['id']) : [];

$isAdmin    = function_exists('isLoggedIn') && isLoggedIn();
$mainMenuId = $mainMenu ? (int)$mainMenu['id'] : 0;

// Récupération des settings du site
$siteName   = get_setting($pdo, 'site_name', 'Fédération Algérienne de Tennis de Table');
$siteName   = str_replace("\xC2\xA0", ' ', html_entity_decode($siteName, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
$siteLogo   = get_setting($pdo, 'site_logo', '');
$arabicName = get_setting($pdo, 'fatt_arabic_title', 'الإتحادية الجزائرية لكرة الطاولة');

if ($siteLogo === '') {
    $siteLogo = theme_url('assets/images/logo-fatt.png');
} else {
    $siteLogo = BASE_URL . ltrim($siteLogo, '/');
}

$nameColor   = get_setting($pdo, 'site_name_color', '#2c3e50');
$accentColor = get_setting($pdo, 'site_name_color_accent', '#96bf11');
$brandFont   = get_setting($pdo, 'site_name_font_family', '');
$brandSize   = get_setting($pdo, 'site_name_font_size', '');
$brandBold   = get_setting($pdo, 'site_name_bold', '1');
$brandItalic = get_setting($pdo, 'site_name_italic', '0');
$brandUnderline = get_setting($pdo, 'site_name_underline', '0');
$brandHtml   = get_setting($pdo, 'site_name_html', '');
?>

<!-- Header Top avec Logo -->
<header class="fatt-header-top">
    <div class="container">
        <div class="header-content">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>" aria-label="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?> — Retour à l'accueil">
                <img class="logo-img" src="<?php echo htmlspecialchars($siteLogo, ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?>" data-ie-logo>
                <span class="brand-text">
                    <span class="brand-main" data-ie-setting="site_name"><?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="brand-arabic" data-ie-setting="fatt_arabic_title"><?php echo htmlspecialchars($arabicName, ENT_QUOTES, 'UTF-8'); ?></span>
                </span>
            </a>
        </div>
    </div>
</header>

<!-- Navbar principale -->
<nav class="fatt-navbar navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#fattNavbar"
                aria-controls="fattNavbar" aria-expanded="false" aria-label="Ouvrir le menu de navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="fattNavbar">
            <ul class="navbar-nav me-auto align-items-center">
                <?php foreach ($menuItems as $item):
                    $params   = $item['params'] ? json_decode($item['params'], true) : [];
                    $showIcon = !isset($params['icon']) || $params['icon'];
                    $icon     = ($showIcon && !empty($item['icon'])) ? htmlspecialchars($item['icon']) : '';
                    $hasChildren = !empty($item['children']);
                ?>
                <li class="nav-item<?php echo $hasChildren ? ' dropdown' : ''; ?>"
                    data-ie-menu-item="<?php echo (int)$item['id']; ?>"
                    data-ie-menu-title="<?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-ie-menu-url="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-ie-menu-icon="<?php echo htmlspecialchars($item['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    data-ie-menu-position="<?php echo (int)$item['position']; ?>"
                    data-ie-menu-parent="<?php echo (int)($item['parent_id'] ?? 0); ?>"
                    data-ie-menu-active="<?php echo (int)$item['active']; ?>"
                    data-ie-menu-showicon="<?php echo (int)$showIcon; ?>">
                    <a class="nav-link<?php echo $hasChildren ? ' dropdown-toggle' : ''; ?>"
                       href="<?php echo htmlspecialchars(fatt_menu_url($item['url']), ENT_QUOTES, 'UTF-8'); ?>"
                       <?php echo $hasChildren ? 'role="button" data-bs-toggle="dropdown" aria-expanded="false"' : ''; ?>>
                        <?php if ($icon): ?><i class="<?php echo $icon; ?> me-1"></i><?php endif; ?>
                        <?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>

                    <?php if ($isAdmin): ?>
                    <div class="ie-menu-actions">
                        <button type="button" class="ie-menu-btn" data-ie-menu-edit title="Modifier" aria-label="Modifier <?php echo htmlspecialchars($item['title']); ?>">✎</button>
                        <button type="button" class="ie-menu-btn danger" data-ie-menu-delete title="Supprimer" aria-label="Supprimer <?php echo htmlspecialchars($item['title']); ?>">🗑</button>
                    </div>
                    <?php endif; ?>

                    <?php if ($hasChildren): ?>
                    <ul class="dropdown-menu">
                        <?php foreach ($item['children'] as $child):
                            $cp   = $child['params'] ? json_decode($child['params'], true) : [];
                            $ci   = (!isset($cp['icon']) || $cp['icon']) && !empty($child['icon']) ? htmlspecialchars($child['icon']) : '';
                        ?>
                        <li data-ie-menu-item="<?php echo (int)$child['id']; ?>"
                            data-ie-menu-title="<?php echo htmlspecialchars($child['title'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-ie-menu-url="<?php echo htmlspecialchars($child['url'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-ie-menu-icon="<?php echo htmlspecialchars($child['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            data-ie-menu-parent="<?php echo (int)($child['parent_id'] ?? 0); ?>"
                            data-ie-menu-active="<?php echo (int)$child['active']; ?>"
                            data-ie-menu-showicon="<?php echo (int)($cp['icon'] ?? 1); ?>"
                            style="position:relative;">
                            <a class="dropdown-item" href="<?php echo BASE_URL . ltrim($child['url'], '/'); ?>">
                                <?php if ($ci): ?><i class="<?php echo $ci; ?> me-2"></i><?php endif; ?>
                                <?php echo htmlspecialchars($child['title']); ?>
                            </a>
                            <?php if ($isAdmin): ?>
                            <div class="ie-menu-actions">
                                <button type="button" class="ie-menu-btn" data-ie-menu-edit title="Modifier" aria-label="Modifier <?php echo htmlspecialchars($child['title']); ?>">✎</button>
                                <button type="button" class="ie-menu-btn danger" data-ie-menu-delete title="Supprimer" aria-label="Supprimer <?php echo htmlspecialchars($child['title']); ?>">🗑</button>
                            </div>
                            <?php endif; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>

                <?php if ($isAdmin): ?>
                <li class="nav-item">
                    <button type="button" class="ie-menu-add nav-link border-0 bg-transparent" data-ie-menu-add title="Ajouter un élément au menu" aria-label="Ajouter un élément au menu">
                        <i class="fa-solid fa-plus me-1" style="color:#96bf11;"></i>Ajouter
                    </button>
                </li>
                <?php endif; ?>
            </ul>

            <div class="navbar-right ms-lg-3">
                <?php if (isset($_SESSION['admin_id'])): ?>
                <a class="nav-link admin-link" href="<?php echo BASE_URL; ?>admin/dashboard.php">
                    <i class="fa-solid fa-gauge me-1"></i>Administration
                </a>
                <?php else: ?>
                <a class="nav-link admin-link" href="<?php echo BASE_URL; ?>login.php">
                    <i class="fa-solid fa-lock me-1"></i>Connexion
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php if ($isAdmin): ?>
<?php
// Liste plate de tous les éléments du menu (parents + enfants) pour l'éditeur JS
$navItems = $mainMenu ? $menuModel->getItemsWithChildren($mainMenu['id'], false) : [];
$menuListData = [];
foreach ($navItems as $it) {
    $menuListData[] = [
        'id'       => (int)$it['id'],
        'title'    => $it['title'],
        'url'      => $it['url'],
        'parent'   => (int)($it['parent_id'] ?? 0),
        'position' => (int)$it['position'],
    ];
    foreach (($it['children'] ?? []) as $ch) {
        $menuListData[] = [
            'id'       => (int)$ch['id'],
            'title'    => $ch['title'],
            'url'      => $ch['url'],
            'parent'   => (int)($ch['parent_id'] ?? 0),
            'position' => (int)$ch['position'],
        ];
    }
}
?>
<script>
window.__ieMenu = {
    menuId: <?php echo (int)$mainMenuId; ?>,
    items: <?php echo json_encode($menuListData, JSON_UNESCAPED_UNICODE); ?>,
    baseUrl: <?php echo json_encode(BASE_URL); ?>
};
window.__ieBrand = {
    color: <?php echo json_encode($nameColor); ?>,
    accent: <?php echo json_encode($accentColor); ?>,
    font: <?php echo json_encode($brandFont); ?>,
    size: <?php echo json_encode($brandSize); ?>,
    bold: <?php echo json_encode($brandBold === '1' ? 1 : 0); ?>,
    italic: <?php echo json_encode($brandItalic === '1' ? 1 : 0); ?>,
    underline: <?php echo json_encode($brandUnderline === '1' ? 1 : 0); ?>,
    html: <?php echo json_encode($brandHtml !== '' ? $brandHtml : ''); ?>
};
</script>
<?php endif; ?>