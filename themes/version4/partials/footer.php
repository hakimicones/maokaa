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
?>
<footer class="fatt-footer">
    <div class="container">
        <div class="footer-main">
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
                    <a class="social-link" href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a class="social-link" href="#" aria-label="X (Twitter)"><i class="fab fa-x-twitter"></i></a>
                    <a class="social-link" href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a class="social-link" href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h5 class="footer-title">Liens rapides</h5>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                    <li><a href="<?php echo BASE_URL; ?>news">Actualités</a></li>
                    <li><a href="<?php echo BASE_URL; ?>competition">Compétitions</a></li>
                    <li><a href="<?php echo BASE_URL; ?>galeries">Galeries</a></li>
                    <li><a href="<?php echo BASE_URL; ?>contact">Nous contacter</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h5 class="footer-title">La Fédération</h5>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>fatt">La FATT</a></li>
                    <li><a href="<?php echo BASE_URL; ?>tennis">Tennis de Table</a></li>
                    <li><a href="<?php echo BASE_URL; ?>ligues">Ligues et Régions</a></li>
                    <li><a href="<?php echo BASE_URL; ?>dtn">D.T.N</a></li>
                    <li><a href="<?php echo BASE_URL; ?>annuaire">Annuaire</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h5 class="footer-title">Compétitions</h5>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>competition">Championnat National</a></li>
                    <li><a href="<?php echo BASE_URL; ?>calendrier-des-competitions">Calendrier 2025-2026</a></li>
                    <li><a href="<?php echo BASE_URL; ?>classements">Classement National</a></li>
                    <li><a href="<?php echo BASE_URL; ?>reglements-des-competitions">Règlements</a></li>
                    <li><a href="<?php echo BASE_URL; ?>liste-competitions">Toutes les compétitions</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="copyright" data-ie-setting="footer_copyright">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($copyright, ENT_QUOTES, 'UTF-8'); ?></p>
            <nav class="footer-legal" aria-label="Liens légaux">
                <a href="#">Mentions légales</a>
                <a href="#">Politique de confidentialité</a>
            </nav>
        </div>
    </div>
</footer>

<?php if ($footerAdmin): ?>
<script src="<?php echo theme_url('assets/js/site-editing.js'); ?>"></script>
<?php endif; ?>
