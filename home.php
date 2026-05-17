<?php // home.php ?>
<div class="page-content">
    <div class="page-header mb-4">
        <h2 class="page-title"><i class="fas fa-home me-2 text-primary"></i>Home</h2>
        <hr>
    </div>

    <!-- Profile Card Horizontal (Bootstrap) -->
    <div class="card mb-4 shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="img/profile.jpeg" class="img-fluid rounded-start h-100 object-fit-cover"
                     alt="Profile Photo" 
                     style="width:100%;
                            height:100%;
                            min-height:200px;
                            max-height:300px; 
                            object-fit:cover;
                            object-position: center top;"
                            onerror="this.src='https://via.placeholder.com/300x250/2c3e50/ffffff?text=Foto+Profil'">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title fw-bold text-primary">Halo, Saya Vika Reva! 👋</h3>
                    <p class="card-text text-muted mb-2">
                        <i class="fas fa-map-marker-alt me-1"></i>Indonesia &nbsp;|&nbsp;
                        <i class="fas fa-briefcase me-1"></i>Mahasiswa &nbsp;|&nbsp;
                        <i class="fas fa-graduation-cap me-1"></i>Sistem Informasi
                    </p>
                    <p class="card-text">
                        Selamat datang di portofolio saya! Saya adalah seorang mahasiswa Sistem Informasi
                        yang memiliki passion di bidang pengembangan web. Saya suka belajar teknologi baru
                        dan menciptakan solusi digital yang inovatif.
                    </p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="index.php?page=about" class="btn btn-primary btn-sm">
                            <i class="fas fa-user me-1"></i>About Me
                        </a>
                        <a href="index.php?page=contact" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-envelope me-1"></i>Contact
                        </a>
                        <a href="index.php?page=produk_list" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-graduation-cap me-1"></i>My Studies
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-primary border-top border-4 shadow-sm">
                <div class="card-body text-center">
                    <div class="feature-icon mb-2">
                        <i class="fas fa-code fa-2x text-primary"></i>
                    </div>
                    <h6 class="card-title fw-bold">Web Development</h6>
                    <p class="card-text small text-muted">PHP, HTML5, CSS3, JavaScript, Bootstrap</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-success border-top border-4 shadow-sm">
                <div class="card-body text-center">
                    <div class="feature-icon mb-2">
                        <i class="fas fa-database fa-2x text-success"></i>
                    </div>
                    <h6 class="card-title fw-bold">Database</h6>
                    <p class="card-text small text-muted">MySQL, phpMyAdmin, SQL Query</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-warning border-top border-4 shadow-sm">
                <div class="card-body text-center">
                    <div class="feature-icon mb-2">
                        <i class="fas fa-paint-brush fa-2x text-warning"></i>
                    </div>
                    <h6 class="card-title fw-bold">UI/UX Design</h6>
                    <p class="card-text small text-muted">Figma, Adobe XD, Canva</p>
                </div>
            </div>
        </div>
    </div>
</div>