<?php
require_once 'includes/functions.php';
include 'partials/header.php';
?>

<!-- Page Header -->
<section class="hero-section-mini position-relative overflow-hidden py-5 d-flex align-items-center">
    <div class="hero-bg"></div>
    <div class="container position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold text-white">Kona-ba Ami</h1>
        <p class="lead text-white-50">Haree besik liu kona-ba Sistema Informasaun Merkadu Dili</p>
    </div>
</section>

<style>
.hero-section-mini {
    min-height: 250px;
    background-color: #000;
}
.hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('assets/images/hero-bg.png');
    background-size: cover;
    background-position: center;
    filter: blur(5px) brightness(0.3);
    animation: heroZoom 15s infinite alternate ease-in-out;
}

@keyframes heroZoom {
    from { transform: scale(1); }
    to { transform: scale(1.1); }
}
</style>

<!-- Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Objetivu Website</h3>
                        <p>Sistema Informasaun Merkadu Dili eziste hanesan portal informasaun ho objetivu:</p>
                        <ul class="mb-4">
                            <li>Fasilita komunidade no turista sira atu buka lokalizasaun merkadu tradisionál no modernu iha Sidade Dili.</li>
                            <li>Fó informasaun kompletu kona-ba oráriu loke no deskrisaun merkadu ida-idak.</li>
                            <li>Promove merkadu lokál sira hanesan sentru ekonómiku komunidade Timor-Leste nian.</li>
                            <li>Apoia programa governu nian iha dezenvolvimentu ekonomia lokál.</li>
                        </ul>
                        
                        <h3 class="fw-bold mb-4">Benefísiu ba Komunidade</h3>
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-map-marked-alt fa-2x text-danger"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>Aksesu Informasaun Fasil</h5>
                                        <p class="text-muted">Informasaun lokalizasaun merkadu bele asesu iha kualkér tempu no fatin.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-clock fa-2x text-danger"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>Efisénsia Tempu</h5>
                                        <p class="text-muted">Hatene oráriu loke merkadu nian molok vizita.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-users fa-2x text-danger"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>Apoia Ekonomia Lokál</h5>
                                        <p class="text-muted">Ajuda negosiante lokál sira atu hetan vizitante barak liu.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-globe fa-2x text-danger"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>Gia ba Turista</h5>
                                        <p class="text-muted">Ajuda turista estranjeiru buka fatin sosa sasán iha Dili.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h3 class="fw-bold mb-4">Fonte Dadus</h3>
                        <p>Dadus ne'ebé hatudu iha sistema ne'e mai husi:</p>
                        <ul>
                            <li>Peskiza direita husi ekipa dezenvolvedór.</li>
                            <li>Dadus husi Diresaun Kómersiu no Indústria Munisípiu Dili.</li>
                            <li>Kontribuisaun no sujestaun husi komunidade.</li>
                            <li>OpenStreetMap ba dadus mapa báziku.</li>
                        </ul>
                        
                        <div class="alert alert-warning mt-4 text-dark border-0 shadow-sm" style="background-color: #ffc107;">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Atualizasaun Dadus:</strong> Ami atualiza informasaun merkadu regulármente. Se Ita hetan dadus ne'ebé la tuir, favor kontaktu ami liu husi pájina kontaktu.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>