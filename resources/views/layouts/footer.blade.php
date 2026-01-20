<div class="footer-outer gray-300">
    <div class="footer-area">
        <div class="container">

            <div class="footer-bottom">
                <div class="align-items-center">
                    <div class="mx-auto col-lg-5  order-3 order-lg-1">
                        <div class="footer-copyright text-center">
                            <p>&copy;2026 Wellnest Festival Indonesia</p>
                        </div>
                    </div>
                    {{-- <div class="col-lg-3 col-md-6 order-1 order-lg-2">
                        <div class="footer-logo">
                            <a href="#"><img src="assets/images/logo-v2.png" alt=""></a>
                        </div>
                    </div> --}}
                    {{-- <div class="col-lg-4 col-md-6 order-2 order-lg-3">
                        <ul class="d-flex footer-social-links justify-content-lg-end justify-content-center">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-whatsapp"></i></a></li>
                        </ul>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function clearBoothSession() {
        // Menghapus data spesifik kegiatan
        localStorage.removeItem('selected_activity_id');
        localStorage.removeItem('selected_activity_name');
        
        // Atau jika ingin hapus SEMUA data di local storage:
        // localStorage.clear();
    }
</script>
