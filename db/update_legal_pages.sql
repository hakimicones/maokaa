-- Contenu des pages légales : mentions-legales (id 26) et politique-confidentialite (id 27)
-- Encodage UTF-8 (fichier exécuté avec --default-character-set=utf8mb4)

-- ============================================
-- PAGE : Mentions légales (id 26)
-- ============================================

UPDATE content SET
body = '<section class="py-5" style="background-color:#f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="section-title"><i class="fas fa-scale-balanced me-2"></i>Mentions légales</h2>

                <div class="info-card">
                    <h3>Éditeur du site</h3>
                    <p>Le présent site Internet est édité par la <strong>Fédération Algérienne de Tennis de Table (FATT)</strong>, organisme chargé de la promotion et du développement du tennis de table en Algérie.</p>
                    <ul class="mb-0">
                        <li><strong>Adresse</strong> : Complexe sportif olympique, Alger, Algérie</li>
                        <li><strong>Téléphone</strong> : +213 21 123 45 67</li>
                        <li><strong>Email</strong> : info@fatt.dz</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Directeur de la publication</h3>
                    <p>Le Président de la Fédération Algérienne de Tennis de Table.</p>
                </div>

                <div class="info-card">
                    <h3>Hébergement du site</h3>
                    <p>Le site est hébergé par un prestataire d''hébergement Internet. Les coordonnées complètes de l''hébergeur sont disponibles sur simple demande adressée à l''éditeur.</p>
                </div>

                <div class="info-card">
                    <h3>Propriété intellectuelle</h3>
                    <p>L''ensemble des contenus présents sur ce site (textes, images, logos, vidéos, documents téléchargeables) est protégé par le droit de la propriété intellectuelle. Toute reproduction, représentation, modification ou diffusion, totale ou partielle, des contenus du site, par quelque procédé que ce soit, sans l''autorisation écrite préalable de la FATT, est interdite et constituerait une contrefaçon.</p>
                    <p>Les logos et marques des partenaires affichés sur le site demeurent la propriété exclusive de leurs titulaires respectifs.</p>
                </div>

                <div class="info-card">
                    <h3>Responsabilité</h3>
                    <p>La FATT s''efforce d''assurer l''exactitude des informations diffusées sur ce site. Toutefois, elle ne peut garantir l''absence d''erreurs ou d''omissions et se réserve le droit de modifier les contenus à tout moment sans préavis.</p>
                    <p>La FATT décline toute responsabilité quant à l''utilisation qui pourrait être faite des informations présentes sur ce site, ainsi qu''à l''égard des sites tiers accessibles par les liens hypertextes qui y figurent.</p>
                </div>

                <div class="info-card">
                    <h3>Droit applicable</h3>
                    <p>Le présent site est soumis au droit algérien. En cas de litige relatif à l''utilisation du site, et à défaut de résolution amiable, les tribunaux algériens seront seuls compétents.</p>
                </div>
            </div>
        </div>
    </div>
</section>',
meta_title = 'Mentions légales - FATT',
meta_description = 'Mentions légales du site officiel de la Fédération Algérienne de Tennis de Table : éditeur, hébergement, propriété intellectuelle et responsabilité.',
updated_at = NOW()
WHERE id = 26;

-- ============================================
-- PAGE : Politique de confidentialité (id 27)
-- ============================================

UPDATE content SET
body = '<section class="py-5" style="background-color:#f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="section-title"><i class="fas fa-user-shield me-2"></i>Politique de confidentialité</h2>

                <div class="info-card">
                    <h3>1. Responsable du traitement</h3>
                    <p>La <strong>Fédération Algérienne de Tennis de Table (FATT)</strong>, dont le siège est situé au Complexe sportif olympique, Alger, est responsable du traitement des données personnelles collectées sur le présent site.</p>
                </div>

                <div class="info-card">
                    <h3>2. Données collectées</h3>
                    <p>Le site peut être amené à collecter les données suivantes :</p>
                    <ul>
                        <li><strong>Formulaire de contact</strong> : nom, prénom, adresse email, numéro de téléphone (facultatif) et le contenu de votre message ;</li>
                        <li><strong>Navigation</strong> : informations techniques relatives à votre visite (pages consultées, durée de consultation, type de navigateur).</li>
                    </ul>
                    <p class="mb-0">Aucune donnée sensible n''est collectée par le site.</p>
                </div>

                <div class="info-card">
                    <h3>3. Finalités du traitement</h3>
                    <p>Les données collectées sont utilisées exclusivement pour :</p>
                    <ul class="mb-0">
                        <li>Répondre aux demandes de contact et informations transmises via le formulaire ;</li>
                        <li>Améliorer la qualité et le contenu du site (statistiques de navigation) ;</li>
                        <li>Assurer la sécurité du site et prévenir les abus.</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>4. Conservation des données</h3>
                    <p>Les données transmises via le formulaire de contact sont conservées pendant la durée nécessaire au traitement de votre demande, puis archivées ou supprimées selon les besoins de la Fédération, dans le respect de la réglementation en vigueur.</p>
                </div>

                <div class="info-card">
                    <h3>5. Communication à des tiers</h3>
                    <p>Les données personnelles collectées sur ce site ne font l''objet d''aucune vente, location ou cession à des tiers. Elles ne sont accessibles qu''au personnel habilité de la FATT et, le cas échéant, aux prestataires techniques (hébergement) liés par une obligation de confidentialité.</p>
                </div>

                <div class="info-card">
                    <h3>6. Cookies</h3>
                    <p>Le site utilise uniquement des cookies techniques strictement nécessaires à son fonctionnement (gestion de session, sécurité). Aucun cookie publicitaire ou de suivi tiers n''est déposé sans votre consentement.</p>
                </div>

                <div class="info-card">
                    <h3>7. Vos droits</h3>
                    <p>Conformément à la réglementation en vigueur relative à la protection des données à caractère personnel, vous disposez des droits suivants sur vos données :</p>
                    <ul>
                        <li>Droit d''accès ;</li>
                        <li>Droit de rectification ;</li>
                        <li>Droit d''opposition au traitement ;</li>
                        <li>Droit à la suppression de vos données.</li>
                    </ul>
                    <p>Pour exercer ces droits, vous pouvez nous contacter à l''adresse email : <strong>info@fatt.dz</strong> ou par courrier postal à l''adresse de la Fédération mentionnée dans les <a href="mentions-legales">mentions légales</a>.</p>
                </div>

                <div class="info-card">
                    <h3>8. Sécurité</h3>
                    <p class="mb-0">La FATT met en œuvre les mesures techniques et organisationnelles appropriées pour protéger vos données personnelles contre tout accès non autorisé, toute perte ou toute divulgation.</p>
                </div>
            </div>
        </div>
    </div>
</section>',
meta_title = 'Politique de confidentialité - FATT',
meta_description = 'Politique de confidentialité du site officiel de la Fédération Algérienne de Tennis de Table : données collectées, finalités, conservation et vos droits.',
updated_at = NOW()
WHERE id = 27;
