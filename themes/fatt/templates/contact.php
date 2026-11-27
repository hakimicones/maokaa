<?php
require_once __DIR__ . '/../includes/content.php';
$isAdmin = isLoggedIn();
$storedTitle = trim((string)($page['title'] ?? ''));
$storedMetaTitle = trim((string)($page['meta_title'] ?? ''));
$storedMetaDescription = trim((string)($page['meta_description'] ?? ''));
$pageBody = trim((string)($page['body'] ?? ''));
$hasLegacyTitle = fatt_is_legacy_content($storedTitle);
$hasLegacyBody = fatt_is_legacy_content($pageBody);
$pageTitle = $storedTitle !== '' && !$hasLegacyTitle ? $storedTitle : 'Nous Contacter';
$metaTitle = $storedMetaTitle !== '' && !fatt_is_legacy_content($storedMetaTitle)
    ? $storedMetaTitle
    : $pageTitle;
$metaDescription = $storedMetaDescription !== '' && !fatt_is_legacy_content($storedMetaDescription)
    ? $storedMetaDescription
    : 'Contactez la Fédération Algérienne de Tennis de Table.';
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
    <meta name="page-slug" content="<?php echo htmlspecialchars($page['slug'] ?? 'contact'); ?>">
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
        <section class="page-hero" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?php echo BASE_URL; ?>themes/fatt/assets/images/banner-accueil.jpg'); height: 40vh; margin-top: 56px;">
            <div class="container">
                <h1><i class="fas fa-envelope me-3"></i><?php echo htmlspecialchars($pageTitle); ?></h1>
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
                <div class="row">
                    <div class="col-md-8">
                        <h2 class="section-title mb-4"><i class="fas fa-envelope-open-text me-2"></i>Formulaire de contact</h2>
                        <div class="contact-form">
                            <h3>Envoyez-nous un message</h3>
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="firstName">Prénom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="lastName">Nom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="email">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="phone">Téléphone</label>
                                        <input type="tel" class="form-control" id="phone" placeholder="+213...">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="subject">Sujet <span class="text-danger">*</span></label>
                                    <select class="form-control" id="subject" required>
                                        <option value="">Choisir un sujet...</option>
                                        <option value="general">Question générale</option>
                                        <option value="membership">Adhésion / Licence</option>
                                        <option value="competition">Compétition</option>
                                        <option value="partnership">Partenariat</option>
                                        <option value="press">Presse</option>
                                        <option value="other">Autre</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="message">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Envoyer le message</button>
                            </form>
                        </div>

                        <h2 class="section-title mt-5"><i class="fas fa-info me-2"></i>Informations de contact</h2>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="info-card">
                                    <h3><i class="fas fa-building me-2"></i>Siège social</h3>
                                    <p>Complexe sportif olympique<br>Alger, Algérie</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="info-card">
                                    <h3><i class="fas fa-phone me-2"></i>Téléphone</h3>
                                    <p>+213 21 123 45 67<br>+213 21 123 45 68</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="info-card">
                                    <h3><i class="fas fa-envelope me-2"></i>Email</h3>
                                    <p>info@fatt.dz<br>contact@fatt.dz</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="info-card">
                                    <h3><i class="fas fa-clock me-2"></i>Horaires d'ouverture</h3>
                                    <p>Lundi - Vendredi<br>08:00 - 16:00</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-card">
                            <h3><i class="fas fa-map-marker-alt me-2"></i>Localisation</h3>
                            <p class="mb-3">Le siège de la Fédération Algérienne de Tennis de Table est situé au Complexe Sportif Olympique à Alger.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm w-100">Voir sur Google Maps</a>
                        </div>

                        <div class="info-card">
                            <h3><i class="fas fa-users me-2"></i>Structure</h3>
                            <ul class="list-unstyled">
                                <li><a href="#">Bureau exécutif</a></li>
                                <li><a href="#">Commissions techniques</a></li>
                                <li><a href="#">Ligues régionales</a></li>
                                <li><a href="#">Arbitres</a></li>
                                <li><a href="#">Entraîneurs</a></li>
                            </ul>
                        </div>

                        <div class="info-card">
                            <h3><i class="fas fa-share-alt me-2"></i>Suivez-nous</h3>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-instagram"></i></a>
                            </div>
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
