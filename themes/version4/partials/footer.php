<?php
if (!function_exists('get_setting')) {
    require_once dirname(__DIR__, 3) . '/includes/settings_helpers.php';
}
$footerAdmin = function_exists('isLoggedIn') && isLoggedIn();
$siteName    = get_setting($pdo, 'site_name', 'Fédération Algérienne de Tennis de Table');
$siteName    = str_replace("\xC2\xA0", ' ', html_entity_decode($siteName, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
$siteLogo    = get_setting($pdo, 'site_logo', '');
if ($siteLogo === '') {
    $siteLogo = theme_url('assets/images/logo-fatt.png');
} else {
    $siteLogo = BASE_URL . ltrim($siteLogo, '/');
}
$description = get_setting($pdo, 'footer_description', 'Promouvoir et développer le tennis de table à travers tout le territoire national, de la formation des jeunes à l\'élite internationale.');
$address     = get_setting($pdo, 'footer_address', 'Complexe sportif olympique, Alger');
$phone       = get_setting($pdo, 'footer_phone', '+213 21 123 45 67');
$email       = get_setting($pdo, 'footer_email', 'info@fatt.dz');
$copyright   = get_setting($pdo, 'footer_copyright', 'FATT — Tous droits réservés.');

// Réseaux sociaux : settings social_*
$socialFacebook  = get_setting($pdo, 'social_facebook', '');
$socialTwitter   = get_setting($pdo, 'social_twitter', '');
$socialInstagram = get_setting($pdo, 'social_instagram', '');
$socialYoutube   = get_setting($pdo, 'social_youtube', '');

// Colonnes de liens éditables : setting JSON footer_columns
// (mêmes clés et même format que le thème ocean — éditées inline via site-editing.js)
$footerColumns = json_decode(get_setting($pdo, 'footer_columns', ''), true);
if (!is_array($footerColumns) || empty($footerColumns)) {
    // Valeurs par défaut : liens actuels du footer (codés en dur dans le fallback uniquement)
    $footerColumns = [
        ['title' => 'Liens rapides', 'links' => [
            ['label' => 'Accueil',            'url' => '/'],
            ['label' => 'Actualités',         'url' => 'news'],
            ['label' => 'Compétitions',       'url' => 'competition'],
            ['label' => 'Galeries',            'url' => 'galeries'],
            ['label' => 'Nous contacter',      'url' => 'contact'],
        ]],
        ['title' => 'La Fédération', 'links' => [
            ['label' => 'La FATT',            'url' => 'fatt'],
            ['label' => 'Tennis de Table',    'url' => 'tennis'],
            ['label' => 'Ligues et Régions',  'url' => 'ligues'],
            ['label' => 'D.T.N',              'url' => 'dtn'],
            ['label' => 'Annuaire',           'url' => 'annuaire'],
        ]],
        ['title' => 'Compétitions', 'links' => [
            ['label' => 'Championnat National',        'url' => 'competition'],
            ['label' => 'Calendrier 2025-2026',         'url' => 'calendrier-des-competitions'],
            ['label' => 'Classement National',          'url' => 'classements'],
            ['label' => 'Règlements',                   'url' => 'reglements-des-competitions'],
            ['label' => 'Toutes les compétitions',      'url' => 'liste-competitions'],
        ]],
    ];
}
?>
<footer class="fatt-footer">
    <div class="container">
        <div class="footer-main" data-footer-cols='<?php echo htmlspecialchars(json_encode($footerColumns, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS), ENT_QUOTES, 'UTF-8'); ?>'>

            <div class="footer-brand">
                <a class="footer-logo" href="<?php echo BASE_URL; ?>" aria-label="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?> — Retour à l'accueil">
                    <img src="<?php echo htmlspecialchars($siteLogo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?>" data-ie-logo style="height:100px;width:auto;">
                </a>
                <p class="footer-description" data-ie-setting="footer_description"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></p>
                <address class="footer-address">
                    <p><i class="fa-solid fa-location-dot me-2"></i><span data-ie-setting="footer_address"><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></span></p>
                    <p><i class="fa-solid fa-phone me-2"></i><span data-ie-setting="footer_phone"><?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></span></p>
                    <p><i class="fa-solid fa-envelope me-2"></i><span data-ie-setting="footer_email"><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></span></p>
                </address>
                <div class="footer-social">
                    <?php if ($socialFacebook !== ''): ?>
                    <a class="social-link" href="<?php echo htmlspecialchars($socialFacebook, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if ($socialTwitter !== ''): ?>
                    <a class="social-link" href="<?php echo htmlspecialchars($socialTwitter, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="X (Twitter)"><i class="fab fa-x-twitter"></i></a>
                    <?php endif; ?>
                    <?php if ($socialInstagram !== ''): ?>
                    <a class="social-link" href="<?php echo htmlspecialchars($socialInstagram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if ($socialYoutube !== ''): ?>
                    <a class="social-link" href="<?php echo htmlspecialchars($socialYoutube, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <?php foreach ($footerColumns as $fcIndex => $fc):
                $fcTitle = $fc['title'] ?? '';
                $fcLinks = isset($fc['links']) && is_array($fc['links']) ? $fc['links'] : [];
            ?>
            <div class="footer-column" data-ie-footer-col="<?php echo (int)$fcIndex; ?>">
                <?php if ($footerAdmin): ?>
                <button type="button" class="ie-footer-edit btn-footer-edit" data-ie-footer-edit="<?php echo (int)$fcIndex; ?>" title="Modifier cette colonne" aria-label="Modifier la colonne <?php echo htmlspecialchars($fcTitle); ?>">✎</button>
                <?php endif; ?>
                <h5 class="footer-title"><?php echo htmlspecialchars($fcTitle, ENT_QUOTES, 'UTF-8'); ?></h5>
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
                    <li><a href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($link['label'] ?? '', ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>

        </div>
        <div class="footer-bottom">
            <p class="copyright" data-ie-setting="footer_copyright">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($copyright, ENT_QUOTES, 'UTF-8'); ?></p>
            <nav class="footer-legal" aria-label="Liens légaux">
                <a href="<?php echo BASE_URL; ?>mentions-legales">Mentions légales</a>
                <a href="<?php echo BASE_URL; ?>politique-confidentialite">Politique de confidentialité</a>
            </nav>
        </div>
    </div>
</footer>

<?php if ($footerAdmin): ?>
<script src="<?php echo theme_url('assets/js/site-editing.js'); ?>"></script>
<?php endif; ?>
