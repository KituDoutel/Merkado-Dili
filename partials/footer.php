    </main>
    
    <!-- Footer -->
    <footer class="bg-dark text-white mt-5">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?php echo SITE_URL; ?>assets/images/Merkado_Dili.png" alt="Logo" style="height: 50px; width: 50px; object-fit: contain; border-radius: 50%; background: white; padding: 5px; margin-right: 15px;">
                        <h5 class="mb-0"><?php echo SITE_NAME; ?></h5>
                    </div>
                    <p class="text-white-50">Portal informasaun ba lokalizasaun merkadu tradisionál no modernu iha Sidade Dili, Timor-Leste.</p>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5>Ligasaun Lalais</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo SITE_URL; ?>" class="text-white-50 text-decoration-none">Varanda</a></li>
                        <li><a href="<?php echo SITE_URL; ?>about.php" class="text-white-50 text-decoration-none">Kona-ba</a></li>
                        <li><a href="<?php echo SITE_URL; ?>contact.php" class="text-white-50 text-decoration-none">Kontaktu</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Kontaktu</h5>
                    <ul class="list-unstyled text-white-50">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Kota Dili, Timor-Leste</li>
                        <li><i class="fas fa-phone me-2"></i> +670 78280480</li>
                        <li><i class="fas fa-envelope me-2"></i> akitudoutel24@gmail.com</li>
                    </ul>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="row">
                <div class="col-12 text-center text-white-50">
                    <small>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Direitu Autór Protexidu.</small>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>assets/js/script.js"></script>
</body>
</html>