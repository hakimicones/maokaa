-- Adaptation du contenu de docs/site-2026/competitions.html pour la page slug "competition"
-- + création des pages cibles : calendrier-des-competitions, classements, reglements-des-competitions, liste-competitions
-- Base : fatt (DB_NAME=fatt dans .env)
-- Note : les liens vers les PDF (uploads/medias/...) sont remplaces par "#" a rattacher via l'admin une fois les medias importes

-- ============================================
-- 1. PAGE PRINCIPALE : Compétitions (slug "competition")
-- Basée sur docs/site-2026/competitions.html
-- ============================================

UPDATE content SET
body = '<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2 class="section-title"><i class="fas fa-trophy me-2"></i>Calendrier des compétitions nationales 2025-2026</h2>
            </div>
        </div>

        <div class="row">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                <div class="info-card">
                    <h3><i class="fas fa-file-download me-2"></i>Calendrier des compétitions nationales 2025-2026</h3>
                    <p>Le calendrier complet des compétitions nationales de la saison 2025-2026 est disponible au téléchargement.</p>
                    <p><a href="#" class="btn btn-primary"><i class="fas fa-download me-2"></i>TÉLÉCHARGER</a></p>
                </div>

                <div class="info-card mt-4">
                    <h3><i class="fas fa-list me-2"></i>Compétitions de la saison</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i><strong>1er Open Fédéral jeunes U9-U12-U15-U19</strong> <span class="text-muted d-block ms-4">16/10/2026 - 17/10/2026</span></li>
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i><strong>1er Tour Critérium National Individuel</strong> <span class="text-muted d-block ms-4">30/10/2026 - 31/10/2026</span></li>
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i><strong>1er tour championnat national par équipes D1 et D2 Dames et Messieurs</strong> <span class="text-muted d-block ms-4">18/12/2026 - 19/12/2026</span></li>
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i><strong>2ème Open Fédéral jeunes U9-U12-U15-U19</strong> <span class="text-muted d-block ms-4">25/12/2026 - 26/12/2026</span></li>
                    </ul>
                    <a href="liste-competitions" class="btn btn-outline-primary btn-sm">Toutes les compétitions <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="col-lg-4">
                <div class="info-card">
                    <h3><i class="fas fa-trophy me-2"></i>Compétitions</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check me-2"></i><a href="calendrier-des-competitions">Calendrier des compétitions nationales 2025-2026</a></li>
                        <li class="mb-2"><i class="fas fa-check me-2"></i><a href="classements">Classement National des Joueurs</a></li>
                        <li class="mb-2"><i class="fas fa-check me-2"></i><a href="reglements-des-competitions">Règlements des compétitions nationales</a></li>
                    </ul>
                </div>
                <div class="info-card mt-4">
                    <h3><i class="fas fa-calendar me-2"></i>Prochaines compétitions</h3>
                    <p class="small text-muted">La liste de toutes les compétitions de la saison 2025 - 2026.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>1er Open Fédéral jeunes U9-U12-U15-U19</strong><span class="d-block small text-muted">16/10/2026 - 17/10/2026</span></li>
                        <li class="mb-2"><strong>1er Tour Critérium National Individuel</strong><span class="d-block small text-muted">30/10/2026 - 31/10/2026</span></li>
                        <li class="mb-2"><strong>1er tour championnat national par équipes D1 et D2</strong><span class="d-block small text-muted">18/12/2026 - 19/12/2026</span></li>
                        <li class="mb-2"><strong>2ème Open Fédéral jeunes U9-U12-U15-U19</strong><span class="d-block small text-muted">25/12/2026 - 26/12/2026</span></li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>',
meta_title = 'Compétitions - FATT',
meta_description = 'Calendrier des compétitions nationales 2025-2026 de la Fédération Algérienne de Tennis de Table.',
updated_at = NOW()
WHERE slug = 'competition';

-- ============================================
-- 2. PAGE : Calendrier des compétitions
-- Basée sur docs/site-2026/competitions/calendrier-des-competitions.html
-- ============================================

INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Calendrier des compétitions nationales 2025-2026', 'calendrier-des-competitions',
'<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2 class="section-title"><i class="fas fa-calendar-alt me-2"></i>Calendrier des compétitions nationales 2025-2026</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-card text-center">
                    <h3><i class="fas fa-file-download me-2"></i>Calendrier 2025-2026</h3>
                    <p>Calendrier des compétitions nationales 2025-2026 :</p>
                    <p><a href="#" class="btn btn-primary btn-lg"><i class="fas fa-download me-2"></i>TÉLÉCHARGER</a></p>
                </div>
            </div>
        </div>
    </div>
</section>',
'Calendrier des compétitions nationales 2025-2026 - FATT', 'Calendrier des compétitions nationales de tennis de table 2025-2026.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE body = VALUES(body), updated_at = NOW();

-- ============================================
-- 3. PAGE : Classement National des Joueurs
-- Basée sur docs/site-2026/competitions/classements.html
-- ============================================

INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Classement National des Joueurs', 'classements',
'<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2 class="section-title"><i class="fas fa-sort-amount-down me-2"></i>Classement National des Joueurs</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="info-card">
                    <h3 class="mb-4">Classements 2025-2026</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement national seniors dames JUIN 2026 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national seniors messieurs JUIN 2026 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes filles Juin 2026 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes garçons Juin 2026 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes filles 2025-2026 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes garçons 2025-2026 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                    </ul>
                    <hr>
                    <h3 class="mb-4 mt-4">Classements 2025</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement national seniors Juillet 2025 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes Juin 2025 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors Dames Février 2025 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors Messieurs Février 2025 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classements Jeunes Filles Janvier 2025 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classements Jeunes Garçons Janvier 2025 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                    </ul>
                    <hr>
                    <h3 class="mb-4 mt-4">Classements 2024</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement Jeunes (U9, U12, U15, U19 F et G) Novembre 2024 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors dames et messieurs Juillet 2024 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Mai 2024 + Système de notation :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Avril 2024 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Janvier 2024 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors dames et messieurs Janvier 2024 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                    </ul>
                    <hr>
                    <h3 class="mb-4 mt-4">Classements 2023</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement Jeunes Novembre 2023 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors dames et messieurs Novembre 2023 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Mars 2023 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Dames et Messieurs Février 2023 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Janvier 2023 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                    </ul>
                    <hr>
                    <h3 class="mb-4 mt-4">Archives</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement national de toutes les catégories au 31.12.2022 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national de toutes les catégories au 31.12.2021 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes Février 2020 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes Octobre 2019 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement T.C Dames et Messieurs Novembre 2019 :</strong> <a href="#" target="_blank">TELECHARGER</a></li>
                    </ul>
                </div>
                <div class="info-card mt-4">
                    <p class="fst-italic">Pour comprendre le fonctionnement du classement national, veuillez télécharger le document explicatif en PDF :</p>
                    <p><a href="#" class="btn btn-outline-primary"><i class="fas fa-file-pdf me-2"></i>Fonctionnement du classement national</a></p>
                </div>
            </div>
        </div>
    </div>
</section>',
'Classement National des Joueurs - FATT', 'Classements nationaux des joueurs de tennis de table en Algérie.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE body = VALUES(body), updated_at = NOW();

-- ============================================
-- 4. PAGE : Règlements des compétitions
-- Basée sur docs/site-2026/competitions/reglements-des-competitions.html
-- ============================================

INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Règlements des compétitions nationales', 'reglements-des-competitions',
'<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2 class="section-title"><i class="fas fa-gavel me-2"></i>Règlements des compétitions nationales</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-card text-center">
                    <p>Les règlements des compétitions peuvent être téléchargés en format PDF en cliquant sur le bouton ci-dessous :</p>
                    <p><a href="#" class="btn btn-primary btn-lg"><i class="fas fa-file-pdf me-2"></i>TÉLÉCHARGER LE RÈGLEMENT</a></p>
                </div>
            </div>
        </div>
    </div>
</section>',
'Règlements des compétitions nationales - FATT', 'Règlements des compétitions nationales de tennis de table.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE body = VALUES(body), updated_at = NOW();

-- ============================================
-- 5. PAGE : Liste des compétitions
-- Basée sur docs/site-2026/competitions/liste.html
-- ============================================

INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Liste des Compétitions', 'liste-competitions',
'<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2 class="section-title"><i class="fas fa-trophy me-2"></i>Compétitions</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-card">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><h4 class="mb-1"><a href="#">Open Fédéral Jeunes</a></h4><a href="#">Détails [+]</a></li>
                        <li class="mb-3"><h4 class="mb-1"><a href="#">Open fédéral toutes catégories</a></h4><a href="#">Détails [+]</a></li>
                        <li class="mb-3"><h4 class="mb-1"><a href="#">Critérium National Individuel</a></h4><a href="#">Détails [+]</a></li>
                        <li class="mb-3"><h4 class="mb-1"><a href="#">Championnat d''Algérie par équipes</a></h4><a href="#">Détails [+]</a></li>
                    </ul>
                </div>
                <div class="info-card mt-4">
                    <h3><i class="fas fa-calendar me-2"></i>Compétitions de la saison 2025 - 2026</h3>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><strong>1er Open Fédéral jeunes U9-U12-U15-U19</strong><span class="d-block small text-muted">16/10/2026 - 17/10/2026</span></li>
                        <li class="mb-2"><strong>1er Tour Critérium National Individuel</strong><span class="d-block small text-muted">30/10/2026 - 31/10/2026</span></li>
                        <li class="mb-2"><strong>1er tour championnat national par équipes D1 et D2 Dames et Messieurs</strong><span class="d-block small text-muted">18/12/2026 - 19/12/2026</span></li>
                        <li class="mb-2"><strong>2ème Open Fédéral jeunes U9-U12-U15-U19</strong><span class="d-block small text-muted">25/12/2026 - 26/12/2026</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>',
'Liste des Compétitions - FATT', 'Liste des compétitions de tennis de table organisées par la FATT.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE body = VALUES(body), updated_at = NOW();
