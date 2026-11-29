-- Page "Guide webmaster" dans le CMS — statut DRAFT (invisible du public)
-- Accessible uniquement depuis l'admin (Pages CMS) une fois connecté

INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language)
VALUES ('Guide Webmaster — Prise en main rapide', 'guide-webmaster',
'<section class="py-5" style="background-color:#f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="section-title"><i class="fas fa-graduation-cap me-2"></i>Prise en main rapide du site FATT</h2>

                <div class="info-card">
                    <h3>1. Accéder à l''administration</h3>
                    <p>Rendez-vous sur <code>/admin/</code> et connectez-vous avec vos identifiants. Vous arrivez sur le tableau de bord.</p>
                </div>

                <div class="info-card">
                    <h3>2. Modifier le contenu d''une page</h3>
                    <ul>
                        <li><strong>Édition en ligne</strong> : connectez-vous en admin, naviguez sur le site, cliquez directement sur le texte à modifier (il se met en surbrillance). Ctrl+S ou clic ailleurs pour enregistrer.</li>
                        <li><strong>Depuis l''admin</strong> : section <strong>Pages CMS</strong> → éditer la page → éditeur riche complet.</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>3. Modifier un lien de téléchargement (PDF)</h3>
                    <p>Sur le site en mode admin, les boutons « TÉLÉCHARGER » ont un <strong>liseré vert pointillé</strong>. Cliquez → choisissez une URL ou parcourez les fichiers du site → Enregistrer.</p>
                </div>

                <div class="info-card">
                    <h3>4. Publier une actualité</h3>
                    <p>Section <strong>Actualités</strong> → « Ajouter une actualité » → titre, extrait, contenu, image → Publier. L''article apparaît sur la page News et les 3 dernières en accueil.</p>
                </div>

                <div class="info-card">
                    <h3>5. Gérer les galeries</h3>
                    <p>Section <strong>Galeries</strong> : éditer un album (titre, couverture), ajouter des photos (upload multiple), réordonner (flèches ↑↓), supprimer, masquer/afficher.</p>
                </div>

                <div class="info-card">
                    <h3>6. Modifier le menu</h3>
                    <p>Sur le site en mode admin, <strong>survolez</strong> un élément du menu : les boutons ✎ et 🗑 apparaissent, plus un bouton « + Ajouter » en fin de menu. La section <strong>Menus</strong> de l''admin donne un contrôle complet (sous-menus, ordre, visibilité).</p>
                </div>

                <div class="info-card">
                    <h3>7. Logo et identité</h3>
                    <ul>
                        <li>Cliquez sur le <strong>logo</strong> (site, mode admin) pour le remplacer.</li>
                        <li>Cliquez sur le <strong>nom de la fédération</strong> pour changer style, couleurs, police.</li>
                        <li>Le titre du hero d''accueil et les textes du footer sont éditables en cliquant dessus.</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>8. Partenaires (sponsors)</h3>
                    <p>Section <strong>Partenaires</strong> : ajouter nom + logo + site web. Les logos s''affichent automatiquement en bas de l''accueil.</p>
                </div>

                <div class="info-card">
                    <h3>9. Messages de contact</h3>
                    <p>Section <strong>Messages</strong> : consultez les demandes du formulaire, marquez-les comme lues après traitement.</p>
                </div>

                <div class="info-card">
                    <h3>10. Réflexes rapides</h3>
                    <ul class="mb-0">
                        <li><i class="fas fa-check text-success me-2"></i>Une page doit être <strong>Publiée</strong> pour être visible</li>
                        <li><i class="fas fa-check text-success me-2"></i>Un élément de menu doit pointer vers une page existante (sinon 404)</li>
                        <li><i class="fas fa-check text-success me-2"></i>SEO : meta title ~55 caractères avec « FATT », meta description ~155 caractères</li>
                        <li><i class="fas fa-check text-success me-2"></i>Sauvegarde de la base à demander régulièrement à l''hébergeur</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>11. Sections de l''admin</h3>
                    <p><strong>Pages CMS</strong> (contenu) · <strong>Actualités</strong> · <strong>Galeries</strong> · <strong>Partenaires</strong> · <strong>Messages</strong> (contact) · <strong>Médias</strong> (bibliothèque d''images) · <strong>Menus</strong> · <strong>Sliders</strong> · <strong>Modules</strong> (activer/désactiver) · <strong>Thèmes</strong> (apparence) · <strong>Utilisateurs</strong> (comptes)</p>
                </div>
            </div>
        </div>
    </div>
</section>',
'Guide Webmaster - FATT (interne)', 'Guide de prise en main rapide du site FATT pour le webmaster — accessible uniquement en mode administrateur.',
'page', 'draft', 'fr')
ON DUPLICATE KEY UPDATE body = VALUES(body), updated_at = NOW();
