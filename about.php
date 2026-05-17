<?php // about.php ?>
<div class="page-content">
    <div class="page-header mb-4">
        <h2 class="page-title"><i class="fas fa-user me-2 text-primary"></i>About Me</h2>
        <hr>
    </div>

    <!-- Accordion Bootstrap -->
    <div class="accordion shadow-sm" id="aboutAccordion">

        <!-- Hobi -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseHobi">
                    <i class="fas fa-heart text-danger me-2"></i> Hobi Saya
                </button>
            </h2>
            <div id="collapseHobi" class="accordion-collapse collapse show" data-bs-parent="#aboutAccordion">
                <div class="accordion-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="text-center p-3 rounded hobby-card">
                                <i class="fas fa-plane fa-2x text-primary mb-2"></i>
                                <p class="mb-0 small fw-bold">Traveling</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-center p-3 rounded hobby-card">
                                <i class="fas fa-microphone fa-2x text-success mb-2"></i>
                                <p class="mb-0 small fw-bold">Menyanyi</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-center p-3 rounded hobby-card">
                                <i class="fas fa-music fa-2x text-warning mb-2"></i>
                                <p class="mb-0 small fw-bold">Mendengarkan Musik</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-center p-3 rounded hobby-card">
                                <i class="fas fa-camera fa-2x text-info mb-2"></i>
                                <p class="mb-0 small fw-bold">Fotografi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Favorite Menu/Makanan -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseMenu">
                    <i class="fas fa-utensils text-warning me-2"></i> Favorite Menu
                </button>
            </h2>
            <div id="collapseMenu" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                <div class="accordion-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-star text-warning me-3"></i>
                            <div>
                                <strong>Seafood</strong>
                                <small class="text-muted d-block">Makanan favorit sejak kecil</small>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-star text-warning me-3"></i>
                            <div>
                                <strong>Pecel Ayam</strong>
                                <small class="text-muted d-block">Selalu jadi pilihan saat lapar</small>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-star text-warning me-3"></i>
                            <div>
                                <strong>Creamy Aren Latte</strong>
                                <small class="text-muted d-block">Minuman wajib setiap saya ke kopken</small>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-star text-warning me-3"></i>
                            <div>
                                <strong>Indomie Goreng Rendang</strong>
                                <small class="text-muted d-block">Camilan favorit malam hari</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Pengalaman Organisasi -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOrg">
                    <i class="fas fa-users text-info me-2"></i> Pengalaman Organisasi
                </button>
            </h2>
            <div id="collapseOrg" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                <div class="accordion-body">
                    <div class="timeline">
                        <div class="timeline-item mb-3">
                            <div class="d-flex align-items-start">
                                <div class="timeline-dot bg-primary me-3 mt-1"></div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-0">Anggota OSIS</h6>
                                        <span class="badge bg-primary">2022 - 2023</span>
                                    </div>
                                    <small class="text-muted">SMK Harapan Bangsa</small>
                                    <p class="mb-0 small mt-1">Pernah menjadi anggota OSIS, berperan dalam pelaksanaan program sekolah serta aktif dalam kegiatan organisasi dan kepemimpinan siswa.</p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-item mb-3">
                            <div class="d-flex align-items-start">
                                <div class="timeline-dot bg-success me-3 mt-1"></div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-0">Anggota Paskibra</h6>
                                        <span class="badge bg-success">2020 - 2021</span>
                                    </div>
                                    <small class="text-muted">SMPN 8 Depok</small>
                                    <p class="mb-0 small mt-1">Pernah menjadi anggota Paskibra, memiliki kedisiplinan tinggi, tanggung jawab, serta pengalaman dalam kegiatan upacara dan pelatihan baris-berbaris.</p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-item mb-3">
                            <div class="d-flex align-items-start">
                                <div class="timeline-dot bg-warning me-3 mt-1"></div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-0">Karang Taruna</h6>
                                        <span class="badge bg-warning text-dark">2019 - sekarang</span>
                                    </div>
                                    <small class="text-muted">Lingkungan Rumah</small>
                                    <p class="mb-0 small mt-1">Aktif sebagai anggota Karang Taruna hingga saat ini, berperan dalam kegiatan sosial kemasyarakatan serta berkontribusi dalam pengembangan lingkungan dan kepemudaan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="timeline-dot bg-info me-3 mt-1"></div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-0">Himpunan Mahasiswa SI </h6>
                                        <span class="badge bg-info"> 2026/sekarang</span>
                                    </div>
                                    <small class="text-muted">STT Terpadu Nurul Fikri</small>
                                    <p class="mb-0 small mt-1">Aktif sebagai anggota Himpunan Mahasiswa SI saat ini, khususnya pada divisi Study Development, dengan peran dalam mendukung pengembangan akademik, penyusunan program pembelajaran, serta peningkatan kualitas belajar mahasiswa.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Skills -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseSkills">
                    <i class="fas fa-tools text-success me-2"></i> Skills & Kemampuan
                </button>
            </h2>
            <div id="collapseSkills" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                <div class="accordion-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">PHP</small><small>50%</small>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-primary" style="width:50%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">HTML & CSS</small><small>70%</small>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-success" style="width:70%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">JavaScript</small><small>50%</small>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-warning" style="width:50%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">MySQL</small><small>75%</small>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-info" style="width:75%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">Bootstrap</small><small>88%</small>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-danger" style="width:88%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>