<?php
// produk_detail.php - Detail Studies
if (!isset($koneksi)) require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: index.php?page=produk_list');
    exit;
}

$res = $koneksi->query("SELECT p.*, s.nama AS level_nama
                        FROM tb_input p
                        LEFT JOIN tb_sekolah s ON p.idlevel = s.id
                        WHERE p.id = $id");

if (!$res || !$res->num_rows) {
    $_SESSION['msg'] = 'Data tidak ditemukan.';
    header('Location: index.php?page=produk_list');
    exit;
}
$row = $res->fetch_assoc();
$foto_path = 'img/' . ($row['foto_sekolah'] ?? '');
$has_foto = !empty($row['foto_sekolah']) && file_exists(__DIR__ . '/img/' . $row['foto_sekolah']);
?>
<div class="page-content">
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="page-title mb-0">
                <i class="fas fa-eye me-2 text-info"></i>Detail Studies
            </h2>
            <a href="index.php?page=produk_list" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
        <hr>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-school me-2"></i>Detail Data Pendidikan
                </div>
                <?php if ($has_foto): ?>
                <div class="text-center py-3 bg-light">
                    <img src="<?= $foto_path ?>" alt="Foto Sekolah"
                         class="img-fluid rounded shadow-sm" style="max-height:220px; object-fit:cover;">
                </div>
                <?php else: ?>
                <div class="text-center py-4 bg-light">
                    <i class="fas fa-school fa-4x text-muted opacity-25"></i>
                    <p class="text-muted mt-2 small">Tidak ada foto</p>
                </div>
                <?php endif; ?>
                <div class="card-body p-4">
                    <table class="table table-borderless detail-table">
                        <tr>
                            <th width="180" class="text-muted"><i class="fas fa-school me-2"></i>Nama Institusi</th>
                            <td class="fw-bold fs-5"><?= htmlspecialchars($row['nama']) ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="fas fa-layer-group me-2"></i>Level</th>
                            <td><span class="badge bg-primary fs-6"><?= htmlspecialchars($row['level_nama'] ?? '-') ?></span></td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="fas fa-calendar me-2"></i>Tahun Lulus</th>
                            <td><?= htmlspecialchars($row['tahun_lulus'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="fas fa-align-left me-2"></i>Keterangan</th>
                            <td><?= nl2br(htmlspecialchars($row['keterangan'] ?? '-')) ?></td>
                        </tr>
                    </table>

                    <?php if (isset($_SESSION['user'])): ?>
                    <div class="d-flex gap-2 mt-3">
                        <a href="index.php?page=produk_form&id=<?= $row['id'] ?>" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="index.php?page=produk_hapus&id=<?= $row['id'] ?>" class="btn btn-danger"
                           onclick="return confirm('Yakin hapus data ini?')">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>