<?php
require_once 'includes/functions.php';

// Ambil data pasar dari database
$stmt = $pdo->query("SELECT * FROM pasar ORDER BY nama_pasar ASC");
$pasar_list = $stmt->fetchAll();

include 'partials/header.php';
?>

<!-- Hero Section -->
<section class="hero-section position-relative overflow-hidden py-5 d-flex align-items-center">
    <div class="hero-bg"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row py-5">
            <div class="col-lg-8">
                <h1 class="display-3 fw-bold text-white mb-3">Benvindu mai <br><span class="text-warning"><?php echo SITE_NAME; ?></span></h1>
                <p class="lead text-white-50 mb-4 fs-4">Buka lokalizasaun merkadu tradisionál no modernu iha Sidade Dili ho fasil. Ita-nia mapa interativu ajuda Ita esplora opsaun oioin atu sosa sasán iha kapitál Timor-Leste nian.</p>
                <div class="d-flex gap-3">
                    <a href="#map" class="btn btn-warning btn-lg px-4 py-3 fw-bold shadow">
                        <i class="fas fa-map-marked-alt me-2"></i>Mapa
                    </a>
                    <a href="about.php" class="btn btn-outline-light btn-lg px-4 py-3 fw-bold">
                        Kona-ba
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    min-height: 600px;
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
    filter: blur(8px) brightness(0.4);
    animation: heroZoom 20s infinite alternate ease-in-out;
}

@keyframes heroZoom {
    from { transform: scale(1); }
    to { transform: scale(1.15); }
}
</style>

<!-- Peta Section -->
<section id="map" class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Mapa Distribulsaun Merkadu iha Sidade Dili</h2>
            <p class="text-muted">Klik marker atu haree informasaun detailu merkadu no diresaun</p>
        </div>
        
        <div class="card shadow">
            <div class="card-body p-0 position-relative">
                <div id="mapid" style="height: 500px; width: 100%; border-radius: 8px; background-color: #f0f0f0;"></div>
                <button id="btn-my-location" class="btn btn-warning position-absolute" style="bottom: 20px; right: 20px; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
                    <i class="fas fa-crosshairs me-1"></i> Fatin Ha'u Nian
                </button>
            </div>
        </div>
        
        <!-- Debug Info -->
        <?php if (empty($pasar_list)): ?>
        <div class="alert alert-warning mt-3">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Seidauk iha dadus merkadu. Favór aumenta dadus liu husi panel admin.
        </div>
        <?php endif; ?>
        
        <!-- Daftar Pasar -->
        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h3 class="fw-bold mb-0">Lista Merkadu</h3>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="btn-group" role="group" aria-label="Filter tipu merkadu">
                        <button type="button" class="btn btn-danger btn-sm filter-jenis active" data-jenis="all">Hotu-hotu</button>
                        <button type="button" class="btn btn-outline-warning btn-sm filter-jenis text-dark" data-jenis="tradisional">Tradisionál</button>
                        <button type="button" class="btn btn-outline-dark btn-sm filter-jenis" data-jenis="modern">Modernu</button>
                    </div>
                    <span class="badge bg-danger"><?php echo count($pasar_list); ?> Merkadu Disponivel</span>
                </div>
            </div>

            <div class="row" id="pasarList">
                <?php foreach ($pasar_list as $pasar): ?>
                <div class="col-md-6 col-lg-4 mb-3 pasar-item" data-jenis="<?php echo e($pasar['jenis'] ?? 'tradisional'); ?>">
                    <div class="card h-100 shadow-sm border-0">
                        <?php if(!empty($pasar['foto'])): ?>
                            <img src="<?php echo SITE_URL; ?>assets/images/pasar/<?php echo $pasar['foto']; ?>" class="card-img-top" alt="<?php echo e($pasar['nama_pasar']); ?>" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-img-top bg-dark text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-store fa-3x text-warning"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-store text-danger me-2"></i>
                                    <?php echo e($pasar['nama_pasar']); ?>
                                </h5>
                                <span class="badge <?php echo badgeJenisMerkadu($pasar['jenis'] ?? 'tradisional'); ?>">
                                    <?php echo ($pasar['jenis'] ?? 'tradisional') === 'modern' ? 'Modernu' : 'Tradisionál'; ?>
                                </span>
                            </div>
                            <p class="card-text">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <?php echo e($pasar['alamat']); ?><br>
                                <i class="fas fa-clock text-warning me-2"></i>
                                <?php echo e($pasar['jam_buka']); ?>
                            </p>
                            <p class="card-text text-muted small">
                                <?php echo e($pasar['deskripsi']); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-sm btn-outline-danger locate-pasar" 
                                   data-lat="<?php echo $pasar['latitude']; ?>" 
                                   data-lng="<?php echo $pasar['longitude']; ?>"
                                   data-nama="<?php echo e($pasar['nama_pasar']); ?>">
                                    <i class="fas fa-map-pin me-1"></i> Haree Mapa
                                </a>
                                <a href="#" class="btn btn-sm btn-warning text-dark fw-bold route-pasar"
                                   data-lat="<?php echo $pasar['latitude']; ?>" 
                                   data-lng="<?php echo $pasar['longitude']; ?>">
                                    <i class="fas fa-directions me-1"></i> Diresaun
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<style>
/* Perbaikan UI Routing Leaflet supaya lebih rapi */
.leaflet-routing-container {
    background-color: white;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    max-height: 300px;
    overflow-y: auto;
    font-size: 12px;
}
</style>

<script>
// Tunggu sampai DOM dan Leaflet siap
document.addEventListener('DOMContentLoaded', function() {
    
    if (typeof L === 'undefined') {
        console.error('Leaflet JS tidak terload!');
        document.getElementById('mapid').innerHTML = '<div class="alert alert-danger m-3">Gagal memuat peta. Periksa koneksi internet Anda.</div>';
        return;
    }
    
    const pasarData = <?php echo json_encode($pasar_list ?: []); ?>;
    const siteUrl = '<?php echo SITE_URL; ?>';
    
    try {
        const map = L.map('mapid').setView([-8.5569, 125.5606], 13);
        
        // Menggunakan layer satelit dari Esri WorldImagery
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 18
        }).addTo(map);

        // Tambahkan label jalan di atas satelit agar keren
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap &copy; CARTO',
            subdomains: 'abcd',
            maxZoom: 18
        }).addTo(map);
        
        const marketIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/2830/2830312.png',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });
        
        let routingControl = null;
        let userLocation = null;
        let userMarker = null;

        // Dapatkan lokasi user jika diizinkan
        map.locate({setView: false, watch: true, maxZoom: 16});

        map.on('locationfound', function(e) {
            userLocation = e.latlng;
            if(!userMarker) {
                userMarker = L.circleMarker(e.latlng, {
                    radius: 8,
                    fillColor: "#007bff",
                    color: "#fff",
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }).addTo(map).bindPopup("Ita-nia lokalizasaun");
            } else {
                userMarker.setLatLng(e.latlng);
            }
        });

        document.getElementById('btn-my-location').addEventListener('click', function() {
            if(userLocation) {
                map.flyTo(userLocation, 16);
            } else {
                alert("Favór ativa lokalizasaun iha ita-nia browser.");
            }
        });
        
        function routeTo(lat, lng) {
            if(!userLocation) {
                alert("Lokalizasaun seidauk hetan. Favór hein ka ativa GPS.");
                return;
            }
            if(routingControl) {
                map.removeControl(routingControl);
            }
            routingControl = L.Routing.control({
                waypoints: [
                    userLocation,
                    L.latLng(lat, lng)
                ],
                routeWhileDragging: false,
                addWaypoints: false,
                lineOptions: {
                    styles: [{color: '#ffc107', opacity: 0.8, weight: 6}]
                },
                createMarker: function() { return null; } // Hilangkan marker default routing
            }).addTo(map);
        }

        if (pasarData.length > 0) {
            pasarData.forEach(pasar => {
                const lat = parseFloat(pasar.latitude);
                const lng = parseFloat(pasar.longitude);
                
                if (isNaN(lat) || isNaN(lng)) return;
                
                const marker = L.marker([lat, lng], { icon: marketIcon }).addTo(map);
                
                let imgHtml = '';
                if(pasar.foto) {
                    imgHtml = `<img src="${siteUrl}assets/images/pasar/${pasar.foto}" style="width:100%; height:120px; object-fit:cover; border-radius:5px; margin-bottom:10px;">`;
                }

                const popupContent = `
                    <div style="min-width: 200px;">
                        ${imgHtml}
                        <h6 class="fw-bold text-danger">${pasar.nama_pasar}</h6>
                        <span class="badge ${pasar.jenis === 'modern' ? 'bg-dark' : 'bg-warning text-dark'} mb-2">${pasar.jenis === 'modern' ? 'Modernu' : 'Tradisionál'}</span>
                        <p class="mb-1"><i class="fas fa-map-marker-alt text-danger"></i> ${pasar.alamat}</p>
                        <p class="mb-1"><i class="fas fa-clock text-warning"></i> ${pasar.jam_buka}</p>
                        <button class="btn btn-sm btn-warning w-100 mt-2 text-dark fw-bold btn-diresaun" data-lat="${lat}" data-lng="${lng}">
                            <i class="fas fa-directions"></i> Diresaun
                        </button>
                    </div>
                `;
                
                marker.bindPopup(popupContent);
            });

            map.on('popupopen', function() {
                const btnDiresaun = document.querySelector('.btn-diresaun');
                if(btnDiresaun) {
                    btnDiresaun.addEventListener('click', function() {
                        const lat = parseFloat(this.getAttribute('data-lat'));
                        const lng = parseFloat(this.getAttribute('data-lng'));
                        routeTo(lat, lng);
                        map.closePopup();
                    });
                }
            });
            
            const markers = [];
            map.eachLayer(layer => {
                if (layer instanceof L.Marker && layer !== userMarker) {
                    markers.push(layer.getLatLng());
                }
            });
            
            if (markers.length > 0) {
                const bounds = L.latLngBounds(markers);
                map.fitBounds(bounds, { padding: [50, 50] });
            }
        }
        
        document.querySelectorAll('.locate-pasar').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const lat = parseFloat(btn.dataset.lat);
                const lng = parseFloat(btn.dataset.lng);
                
                if (!isNaN(lat) && !isNaN(lng)) {
                    map.setView([lat, lng], 18);
                    
                    map.eachLayer(layer => {
                        if (layer instanceof L.Marker && layer !== userMarker) {
                            const pos = layer.getLatLng();
                            if (Math.abs(pos.lat - lat) < 0.0001 && Math.abs(pos.lng - lng) < 0.0001) {
                                layer.openPopup();
                            }
                        }
                    });
                }
            });
        });

        document.querySelectorAll('.route-pasar').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const lat = parseFloat(btn.dataset.lat);
                const lng = parseFloat(btn.dataset.lng);
                
                if (!isNaN(lat) && !isNaN(lng)) {
                    routeTo(lat, lng);
                    document.getElementById('map').scrollIntoView({behavior: 'smooth'});
                }
            });
        });

        document.querySelectorAll('.filter-jenis').forEach(btn => {
            btn.addEventListener('click', function () {
                const jenis = this.dataset.jenis;
                document.querySelectorAll('.filter-jenis').forEach(b => {
                    b.classList.remove('active', 'btn-danger', 'btn-warning', 'btn-dark');
                    b.classList.add('btn-outline-' + (b.dataset.jenis === 'tradisional' ? 'warning text-dark' : b.dataset.jenis === 'modern' ? 'dark' : 'danger'));
                });
                this.classList.remove('btn-outline-danger', 'btn-outline-warning', 'btn-outline-dark', 'text-dark');
                this.classList.add('active');
                if (jenis === 'all') this.classList.add('btn-danger');
                else if (jenis === 'tradisional') this.classList.add('btn-warning', 'text-dark');
                else this.classList.add('btn-dark');

                document.querySelectorAll('.pasar-item').forEach(item => {
                    item.style.display = (jenis === 'all' || item.dataset.jenis === jenis) ? '' : 'none';
                });
            });
        });
        
        setTimeout(() => {
            map.invalidateSize();
        }, 100);
        
    } catch (error) {
        console.error('Error saat inisialisasi peta:', error);
    }
});
</script>

<?php include 'partials/footer.php'; ?>