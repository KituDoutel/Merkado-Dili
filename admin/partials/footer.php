        </div> <!-- End of content-body -->
        
        <!-- Admin Footer -->
        <footer class="admin-footer text-center">
            <small>&copy; <?php echo date('Y'); ?> <strong><?php echo SITE_NAME; ?></strong>. Dezenvolve husi KiTu Dev.</small>
        </footer>
    </div> <!-- End of main-content -->
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 untuk konfirmasi hapus -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Konfirmasi hapus data
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                
                Swal.fire({
                    title: 'Konfirmasaun Hamos',
                    text: 'Ita-boot iha serteza katak ita-boot hakarak atu hamoos dadus ida-nee?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sim, Hamos!',
                    cancelButtonText: 'Kansela'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            });
        });
    </script>
</body>
</html>