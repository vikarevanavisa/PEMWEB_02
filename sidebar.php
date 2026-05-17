<?php // sidebar.php ?>
<div class="sidebar-wrapper">
    <!-- Profile Card -->
    <div class="card sidebar-profile mb-3">
        <div class="card-body text-center">
            <div class="profile-avatar mb-2">
                <img src="img/profileVika.jpeg" alt="Profile" class="rounded-circle profile-img" onerror="this.src='https://via.placeholder.com/80x80/2c3e50/ffffff?text=V'">
            </div>
            <h6 class="card-title fw-bold mb-0">Vika Reva</h6>
            <small class="text-muted">Mahasiswa Sistem Informasi</small>
        </div>
    </div>

    <!-- Navigation List Group -->
    <div class="list-group list-group-flush sidebar-nav mb-3">
        <a href="index.php?page=home" class="list-group-item list-group-item-action <?= (!isset($_GET['page']) || $_GET['page']=='home') ? 'active' : '' ?>">
            <i class="fas fa-home fa-fw me-2"></i>Home
        </a>
        <a href="index.php?page=about" class="list-group-item list-group-item-action <?= (isset($_GET['page']) && $_GET['page']=='about') ? 'active' : '' ?>">
            <i class="fas fa-user fa-fw me-2"></i>About Me
        </a>
        <a href="index.php?page=contact" class="list-group-item list-group-item-action <?= (isset($_GET['page']) && $_GET['page']=='contact') ? 'active' : '' ?>">
            <i class="fas fa-envelope fa-fw me-2"></i>Contact Me
        </a>
    </div>

    <!-- My Studies Section -->
    <div class="sidebar-section mb-3">
        <div class="sidebar-section-title">
            <i class="fas fa-graduation-cap me-2"></i>My Studies
        </div>
        <div class="list-group list-group-flush sidebar-nav">
            <a href="index.php?page=jenis_list" class="list-group-item list-group-item-action <?= (isset($_GET['page']) && $_GET['page']=='jenis_list') ? 'active' : '' ?>">
                <i class="fas fa-layer-group fa-fw me-2"></i>Level
            </a>
            <a href="index.php?page=produk_list" class="list-group-item list-group-item-action <?= (isset($_GET['page']) && in_array($_GET['page'], ['produk_list','produk_form','produk_tambah','produk_detail'])) ? 'active' : '' ?>">
                <i class="fas fa-school fa-fw me-2"></i>Studies
            </a>
        </div>
    </div>

    <!-- Login status -->
    <?php if (!isset($_SESSION['user'])): ?>
        <div class="list-group list-group-flush sidebar-nav">
            <a href="index.php?page=login" class="list-group-item list-group-item-action <?= (isset($_GET['page']) && $_GET['page']=='login') ? 'active' : '' ?>">
                <i class="fas fa-sign-in-alt fa-fw me-2"></i>Login
            </a>
        </div>
    <?php else: ?>
        <div class="sidebar-section mb-3">
            <div class="sidebar-section-title text-success">
                <i class="fas fa-check-circle me-2"></i>Logged In
            </div>
            <div class="list-group list-group-flush sidebar-nav">
                <div class="list-group-item">
                    <small><i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['user']['nama']) ?></small><br>
                    <!-- Perbaikan: Menambahkan ?? 'User' untuk menangani undefined key "role" -->
                    <span class="badge bg-primary"><?= htmlspecialchars($_SESSION['user']['role'] ?? 'User') ?></span>
                </div>
                <a href="index.php?page=logout" class="list-group-item list-group-item-action text-danger">
                    <i class="fas fa-sign-out-alt fa-fw me-2"></i>Logout
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
