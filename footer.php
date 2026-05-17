<?php // footer.php ?>
<footer class="footer-section mt-4">
    <!-- Bootstrap Alert Component for footer info -->
    <div class="alert alert-primary alert-dismissible mb-0 rounded-0 border-0 footer-alert" role="alert">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <strong><i class="fas fa-gem me-2"></i>Portofolio Vika</strong>
                    &nbsp;&mdash;&nbsp;
                    <small>Dibuat dengan <i class="fas fa-heart text-danger"></i> menggunakan PHP & Bootstrap</small>
                </div>
                <div class="col-md-4 text-md-center mt-1 mt-md-0">
                    <small class="text-white-50">
                        <i class="fas fa-code me-1"></i>TUGAS 1 &mdash; Personal Home Page RWD Bootstrap
                    </small>
                </div>
                <div class="col-md-2 text-md-end mt-1 mt-md-0">
                    <small>&copy; <?= date('Y') ?> Vika</small>
                </div>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
</footer>