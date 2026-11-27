-- Adaptation du contenu du dossier docs/site-2026/ligues/
-- pour la page id 14, slug "ligues"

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
                <div class="panel-box">
                    <div class="titles">
                        <h4><i class="fas fa-trophy me-2"></i>Compétitions de la saison 2025 - 2026</h4>
                    </div>
                    <ul class="list-diary">
                        <li><h5><a href="#">1er Open Fédéral jeunes U9-U12-U15-U19</a> <span>16/10/2026 - 17/10/2026</span></h5></li>
                        <li><h5><a href="#">1er Tour Critérium National Individuel</a> <span>30/10/2026 - 31/10/2026</span></h5></li>
                        <li><h5><a href="#">1er tour championnat national par équipes D1 et D2 Dames et Messieurs</a> <span>18/12/2026 - 19/12/2026</span></h5></li>
                        <li><h5><a href="#">2éme Open Fédéral jeunes U9-U12-U15-U19</a> <span>25/12/2026 - 26/12/2026</span></h5></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>', updated_at = NOW() WHERE slug = 'ligues';
