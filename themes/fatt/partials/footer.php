<?php
// themes/fatt/partials/footer.php
// Footer FATT - Utilise le système de settings du CMS
if (!function_exists('get_setting')) {
    require_once dirname(__DIR__, 3) . '/includes/settings_helpers.php';
}

$footerAdmin = function_exists('isLoggedIn') && isLoggedIn();
$siteName = get_setting($pdo, 'site_name', 'Fédération Algérienne de Tennis de Table');
$siteName = str_replace("\xC2\xA0", ' ', html_entity_decode($siteName, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
$siteLogo = get_setting($pdo, 'site_logo', '');
$nameColor = get_setting($pdo, 'site_name_color', '#2c3e50');
$accentColor = get_setting($pdo, 'site_name_color_accent', '#96bf11');

// Footer columns depuis les settings
$footerColumns = json_decode(get_setting($pdo, 'footer_columns', ''), true);
if (!is_array($footerColumns) || empty($footerColumns)) {
    $footerColumns = [
        ['title' => 'La FATT', 'links' => [
            ['label' => 'Présentation', 'url' => 'fatt-presentation'],
            ['label' => 'Bureau Exécutif', 'url' => 'fatt-bureau'],
            ['label' => 'Palmarès', 'url' => 'fatt-palmares'],
            ['label' => 'D.T.N', 'url' => 'dtn'],
        ]],
        ['title' => 'Compétitions', 'links' => [
            ['label' => 'Championnat National', 'url' => 'competitions/championnat-national'],
            ['label' => 'Coupe d\'Algérie', 'url' => 'competitions/coupe-algerie'],
            ['label' => 'Calendrier', 'url' => 'competitions/calendrier'],
            ['label' => 'Résultats', 'url' => 'competitions/resultats'],
        ]],
    ];
}
?>

<footer class="fatt-footer">
    <div class="container">
        <div class="footer-main" data-footer-cols='<?php echo htmlspecialchars(json_encode($footerColumns, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS), ENT_QUOTES, 'UTF-8'); ?>'>

            <!-- Colonne Brand -->
            <div class="footer-brand">
                <a href="<?php echo BASE_URL; ?>" class="footer-logo" aria-label="<?php echo htmlspecialchars($siteName); ?> — Retour à l'accueil">
                    <?php if (!empty($siteLogo)): ?>
                        <img src="<?php echo BASE_URL . ltrim($siteLogo, '/'); ?>" alt="<?php echo htmlspecialchars($siteName); ?>" data-ie-logo style="height:80px;width:auto;">
                    <?php else: ?>
                        <img src="<?php echo BASE_URL; ?>themes/fatt/assets/images/logo-fatt.png" alt="<?php echo htmlspecialchars($siteName); ?>" data-ie-logo style="height:80px;width:auto;">
                    <?php endif; ?>
                </a>
                <p class="footer-description" data-ie-setting="footer_description">
                    <?php echo htmlspecialchars(get_setting($pdo, 'footer_description', 'Promouvoir et développer le tennis de table à travers le territoire national.')); ?>
                </p>
                <address class="footer-address">
                    <p><i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars(get_setting($pdo, 'footer_address', 'Complexe sportif olympique, Alger')); ?></p>
                    <p><i class="fas fa-phone me-2"></i><a href="tel:<?php echo htmlspecialchars(get_setting($pdo, 'footer_phone', '+213211234567')); ?>" data-ie-setting="footer_phone"><?php echo htmlspecialchars(get_setting($pdo, 'footer_phone', '+213 21 123 45 67')); ?></a></p>
                    <p><i class="fas fa-envelope me-2"></i><a href="mailto:<?php echo htmlspecialchars(get_setting($pdo, 'footer_email', 'info@fatt.dz')); ?>" data-ie-setting="footer_email"><?php echo htmlspecialchars(get_setting($pdo, 'footer_email', 'info@fatt.dz')); ?></a></p>
                </address>
                <div class="footer-social">
                    <a href="<?php echo htmlspecialchars(get_setting($pdo, 'social_facebook', '#')); ?>" class="social-link" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo htmlspecialchars(get_setting($pdo, 'social_twitter', '#')); ?>" class="social-link" title="Twitter" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo htmlspecialchars(get_setting($pdo, 'social_instagram', '#')); ?>" class="social-link" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo htmlspecialchars(get_setting($pdo, 'social_youtube', '#')); ?>" class="social-link" title="YouTube" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Colonnes dynamiques -->
            <?php foreach ($footerColumns as $fcIndex => $fc):
                $fcTitle = $fc['title'] ?? '';
                $fcLinks = isset($fc['links']) && is_array($fc['links']) ? $fc['links'] : [];
            ?>
            <div class="footer-column" data-ie-footer-col="<?php echo $fcIndex; ?>">
                <?php if ($footerAdmin): ?>
                <button type="button" class="btn-footer-edit ie-footer-edit" data-ie-footer-edit="<?php echo $fcIndex; ?>" title="Modifier cette colonne" aria-label="Modifier la colonne <?php echo htmlspecialchars($fcTitle); ?>">✎</button>
                <?php endif; ?>
                <h5 class="footer-title"><?php echo htmlspecialchars($fcTitle); ?></h5>
                <ul class="footer-links">
                    <?php foreach ($fcLinks as $link):
                        $linkUrl = trim($link['url'] ?? '');
                        if ($linkUrl === '') {
                            $href = '#';
                        } elseif (preg_match('#^(https?://|//|mailto:|tel:)#i', $linkUrl)) {
                            $href = $linkUrl;
                        } else {
                            $href = BASE_URL . ltrim($linkUrl, '/');
                        }
                    ?>
                    <li><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($link['label'] ?? ''); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>

        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p class="copyright" data-ie-setting="footer_copyright">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(get_setting($pdo, 'footer_copyright', 'FATT - Fédération Algérienne de Tennis de Table. Tous droits réservés.')); ?>
            </p>
            <nav class="footer-legal" aria-label="Liens légaux">
                <a href="<?php echo BASE_URL; ?>mentions-legales">Mentions légales</a>
                <span>·</span>
                <a href="<?php echo BASE_URL; ?>politique-confidentialite">Politique de confidentialité</a>
            </nav>
        </div>
    </div>
</footer>

<?php if ($footerAdmin): ?>
<script src="<?php echo theme_url('assets/js/site-editing.js'); ?>"></script>
<?php endif; ?>
