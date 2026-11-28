-- Remplacement des liens "#" par les vrais fichiers medias dans images/medias/
-- Base : fatt
-- Chemins absolus depuis la racine web + encodage URL (%20 pour les espaces)
-- Sources : docs/site-2026 (anciennes pages) + images/medias (fichiers reels)

-- ============================================
-- 1. PAGE PRINCIPALE "competition" (id 21) : lien calendrier reel
-- ============================================

UPDATE content SET body = '<section class="py-5" style="background-color: #f8f9fa;">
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
                    <p><a href="/Hebergement/maokaa/assets/images/medias/Org%20et%20comp%C3%A9titions/calendrier%20des%20comp%C3%A9titions/CALENDRIER%2025-26.jpg" target="_blank" class="btn btn-primary"><i class="fas fa-download me-2"></i>TÉLÉCHARGER</a></p>
                </div>

                <div class="info-card mt-4">
                    <h3><i class="fas fa-list me-2"></i>Compétitions de la saison</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i><strong>1er Open Fédéral jeunes U9-U12-U15-U19</strong> <span class="text-muted d-block ms-4">16/10/2026 - 17/10/2026</span></li>
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i><strong>1er Tour Critérium National Individuel</strong> <span class="text-muted d-block ms-4">30/10/2026 - 31/10/2026</span></li>
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i><strong>1er tour championnat national par équipes D1 et D2 Dames et Messieurs</strong> <span class="text-muted d-block ms-4">18/12/2026 - 19/12/2026</span></li>
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i><strong>2ème Open Fédéral jeunes U9-U12-U15-U19</strong> <span class="text-muted d-block ms-4">25/12/2026 - 26/12/2026</span></li>
                    </ul>
                    <a href="/Hebergement/maokaa/liste-competitions" class="btn btn-outline-primary btn-sm">Toutes les compétitions <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="col-lg-4">
                <div class="info-card">
                    <h3><i class="fas fa-trophy me-2"></i>Compétitions</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check me-2"></i><a href="/Hebergement/maokaa/calendrier-des-competitions">Calendrier des compétitions nationales 2025-2026</a></li>
                        <li class="mb-2"><i class="fas fa-check me-2"></i><a href="/Hebergement/maokaa/classements">Classement National des Joueurs</a></li>
                        <li class="mb-2"><i class="fas fa-check me-2"></i><a href="/Hebergement/maokaa/reglements-des-competitions">Règlements des compétitions nationales</a></li>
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
</section>', updated_at = NOW()
WHERE slug = 'competition';

-- ============================================
-- 2. PAGE "calendrier-des-competitions" (id 22) : lien calendrier reel
-- ============================================

UPDATE content SET body = '<section class="py-5" style="background-color: #f8f9fa;">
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
                    <p><a href="/Hebergement/maokaa/assets/images/medias/Org%20et%20comp%C3%A9titions/calendrier%20des%20comp%C3%A9titions/CALENDRIER%2025-26.jpg" target="_blank" class="btn btn-primary btn-lg"><i class="fas fa-download me-2"></i>TÉLÉCHARGER</a></p>
                </div>
            </div>
        </div>
    </div>
</section>', updated_at = NOW()
WHERE slug = 'calendrier-des-competitions';

-- ============================================
-- 3. PAGE "classements" (id 23) : tous les liens PDF reels
-- ============================================

UPDATE content SET body = '<section class="py-5" style="background-color: #f8f9fa;">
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
                        <li class="mb-2">- <strong>Classement national seniors dames JUIN 2026 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classements%2025-2026/Classement%20national%20seniors%20dames%20JUIN%202026.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national seniors messieurs JUIN 2026 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classements%2025-2026/Classement%20national%20seniors%20messieurs%20JUIN%202026.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes filles Juin 2026 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classements%2025-2026/classeemnt%20national%20jeunes%20Filles%20Juin%20%2026_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes garçons Juin 2026 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classements%2025-2026/Classement%20National%20Jeunes%20Garcons%20JUIN%2026_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes filles 2025-2026 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classements%2025-2026/classeemnt%20national%20jeunes%20Filles%20%20%2025-26%20-%20.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes garçons 2025-2026 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classements%2025-2026/Classeemnt%20National%20Jeunes%20Garcons%2025-26.pdf" target="_blank">TELECHARGER</a></li>
                    </ul>
                    <hr>
                    <h3 class="mb-4 mt-4">Classements 2025</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement national seniors Juillet 2025 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202025/Classement%20national%20seniors%20JUILLET%202025.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes Juin 2025 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202025/Classement%20national%20jeunes%20%20JUIN%202025.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors Dames Février 2025 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202025/Classement%20national%20Seniors%20dames%20F%C3%A9vrier%202025_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors Messieurs Février 2025 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202025/Classement%20national%20Seniors%20messieurs%20F%C3%A9vrier%202025_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classements Jeunes Filles Janvier 2025 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202025/Classeemnt%20national%20jeunes%20Filles%2001.25_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classements Jeunes Garçons Janvier 2025 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202025/Classeemnt%20national%20jeunes%20Garcons%2001.25_.pdf" target="_blank">TELECHARGER</a></li>
                    </ul>
                    <hr>
                    <h3 class="mb-4 mt-4">Classements 2024</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement Jeunes (U9, U12, U15, U19 F et G) Novembre 2024 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202024/Classement%20national%20Novembre%20%202024%20jeunes_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors dames et messieurs Juillet 2024 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202024/Classement%20national%20du%20Mois%20de%20JUILLET%202024%20Seniors_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Mai 2024 + Système de notation :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202024/Classements%20nationaux%20Mai%202024%20jeunes%20%2B%20syst%C3%A8me%20de%20notation_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Avril 2024 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202024/Classement%20national%20jeunes%20_AVRIL%20%202024%20_.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Janvier 2024 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202024/Classement%20national%20jeunes%20du%20Mois%20de%20decembre%20%202023.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors dames et messieurs Janvier 2024 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classt%202024/Classement%20national%20seniors%20du%20Mois%20de%20janvier%202024.pdf" target="_blank">TELECHARGER</a></li>
                    </ul>
                    <hr>
                    <h3 class="mb-4 mt-4">Classements 2023</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement Jeunes Novembre 2023 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/class%202023/Classement%20national%20du%20Mois%20de%20novembre%202023%20jeunes.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Seniors dames et messieurs Novembre 2023 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/class%202023/Classement%20national%20du%20Mois%20de%20novembre%202023%20seniors.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Mars 2023 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/class%202023/CLASSEMENT%20NATIONAL%20JEUNES%20MARS%202023.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Dames et Messieurs Février 2023 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/class%202023/Classement%20national%20D%20et%20M%20Mois%20de%20F%C3%A9vrier%202023.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement Jeunes Janvier 2023 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/class%202023/Classement%20national%20Jeunes%20F%20et%20G%20mois%20de%20Janvier%202023.pdf" target="_blank">TELECHARGER</a></li>
                    </ul>
                    <hr>
                    <h3 class="mb-4 mt-4">Archives</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">- <strong>Classement national de toutes les catégories au 31.12.2022 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classement%20national%20Decembre%202022.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national de toutes les catégories au 31.12.2021 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Classement%20national%20au%20Mois%20de%20Decembre%202021.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes Février 2020 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classement%202019-2020/Classement%20des%20jeunes%20%20F%C3%A9vrier%202020.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement national jeunes Octobre 2019 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classement%202019-2020/Classement%20national%20jeunes%20oct%202019.pdf" target="_blank">TELECHARGER</a></li>
                        <li class="mb-2">- <strong>Classement T.C Dames et Messieurs Novembre 2019 :</strong> <a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/classement%202019-2020/Classement%20TC%20D%20et%20M%20mois%20de%20Novembre%202019.pdf" target="_blank">TELECHARGER</a></li>
                    </ul>
                </div>
                <div class="info-card mt-4">
                    <p class="fst-italic">Pour comprendre le fonctionnement du classement national, veuillez télécharger le document explicatif en PDF :</p>
                    <p><a href="/Hebergement/maokaa/assets/images/medias/Classement%20national/Fonctionnement%20du%20classement%20national%20.pdf" target="_blank" class="btn btn-outline-primary"><i class="fas fa-file-pdf me-2"></i>Fonctionnement du classement national</a></p>
                </div>
            </div>
        </div>
    </div>
</section>', updated_at = NOW()
WHERE slug = 'classements';

-- ============================================
-- 4. PAGE "reglements-des-competitions" (id 24) : liens reglements reels
-- ============================================

UPDATE content SET body = '<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2 class="section-title"><i class="fas fa-gavel me-2"></i>Règlements des compétitions nationales</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-card text-center">
                    <p>Les règlements des compétitions peuvent être téléchargés en format PDF :</p>
                    <p><a href="/Hebergement/maokaa/assets/images/medias/docs/R%C3%A8glements/R%C3%A9glements%20des%20competitions%20nationales%20%2024-25_.pdf" target="_blank" class="btn btn-primary btn-lg me-2 mb-2"><i class="fas fa-file-pdf me-2"></i>Règlement 2024-2025</a></p>
                    <p><a href="/Hebergement/maokaa/assets/images/medias/docs/R%C3%A8glements/Reglement%20des%20comp%C3%A9titions%202015-2016.pdf" target="_blank" class="btn btn-outline-primary mb-2"><i class="fas fa-file-pdf me-2"></i>Règlement 2015-2016 (archive)</a></p>
                </div>
            </div>
        </div>
    </div>
</section>', updated_at = NOW()
WHERE slug = 'reglements-des-competitions';

-- ============================================
-- 5. PAGE "ligues" (id 5) : liens competitions -> page liste-competitions
-- ============================================

UPDATE content SET body = '<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2 class="section-title"><i class="fas fa-map-marker-alt me-2"></i>Ligues et Régions</h2>
                <p class="lead">La Fédération Algérienne de Tennis de Table est structurée en cinq régions sportives couvrant l''ensemble du territoire national.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="info-card">
                    <h3><i class="fas fa-map-pin me-2"></i>Région Centre/Est</h3>
                    <p>Ligues de wilaya : Alger, Boumerdes, Tizi-Ouzou, Béjaïa, M''sila.</p>
                    <p><strong>Qualification individuel jeunes</strong> : la phase qualificative du championnat national individuel jeunes se tient à la Salle O.M.S du Centre de préparation des équipes Nationale, Souidania, Alger.</p>
                    <p><strong>Quotas</strong> : -10 ans, -12 ans, -15 ans, -18 ans et -21 ans : 05 Garçons et 05 Filles par catégorie.</p>
                    <p class="mb-1"><strong>Liste des Participants 1er CRI :</strong></p>
                    <p><a href="/Hebergement/maokaa/assets/images/medias/Org%20et%20comp%C3%A9titions/Crit%C3%A9rium%20Nat%20Ind/CNI%2019-20/Liste%201er%20CRI%20Centre-Est.pdf" target="_blank">Télécharger</a></p>
                    <p class="mb-1"><strong>Les résultats 1er CRI Centre/Est 19-20 :</strong></p>
                    <p><a href="/Hebergement/maokaa/assets/images/medias/Org%20et%20comp%C3%A9titions/Crit%C3%A9rium%20Nat%20Ind/CNI%2019-20/R%C3%A9sultats%201er%20CRI%20Centre%20Est%20%2019-20%20.pdf" target="_blank">Télécharger</a></p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="info-card">
                    <h3><i class="fas fa-map-pin me-2"></i>Région Centre/Ouest</h3>
                    <p>Regroupe les ligues de wilaya du centre ouest du pays. Les compétitions régionales qualificatives se déroulent dans les salles OMS de la région.</p>
                    <p>Les phases qualificatives du critérium individuel et du championnat individuel jeunes y sont organisées chaque saison sportive.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="info-card">
                    <h3><i class="fas fa-map-pin me-2"></i>Région Est</h3>
                    <p>Regroupe les ligues de wilaya de l''est du pays, avec des compétitions régionales qualificatives aux championnats nationaux.</p>
                    <p>La commission régionale Est organise les phases qualificatives du championnat national individuel jeunes et le critérium individuel régional.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="info-card">
                    <h3><i class="fas fa-map-pin me-2"></i>Région Ouest</h3>
                    <p>Regroupe les ligues de wilaya de l''ouest du pays. Les commissions régionales coordonnent l''activité sportive et les compétitions qualificatives de la région.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="info-card">
                    <h3><i class="fas fa-map-pin me-2"></i>Région Sud</h3>
                    <p>Regroupe les ligues de wilaya du sud du pays. La commission régionale Sud informe l''ensemble des ligues de wilaya des phases qualificatives du championnat national individuel jeunes.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="info-card">
                    <h4><i class="fas fa-trophy me-2"></i>Compétitions de la saison 2025 - 2026</h4>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><strong><a href="/Hebergement/maokaa/liste-competitions">1er Open Fédéral jeunes U9-U12-U15-U19</a></strong> <span class="d-block small text-muted">16/10/2026 - 17/10/2026</span></li>
                        <li class="mb-2"><strong><a href="/Hebergement/maokaa/liste-competitions">1er Tour Critérium National Individuel</a></strong> <span class="d-block small text-muted">30/10/2026 - 31/10/2026</span></li>
                        <li class="mb-2"><strong><a href="/Hebergement/maokaa/liste-competitions">1er tour championnat national par équipes D1 et D2 Dames et Messieurs</a></strong> <span class="d-block small text-muted">18/12/2026 - 19/12/2026</span></li>
                        <li class="mb-2"><strong><a href="/Hebergement/maokaa/liste-competitions">2éme Open Fédéral jeunes U9-U12-U15-U19</a></strong> <span class="d-block small text-muted">25/12/2026 - 26/12/2026</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>', updated_at = NOW()
WHERE slug = 'ligues';
