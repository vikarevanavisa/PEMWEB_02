<?php 
// produk_list.php - Daftar Studies/Portofolio Pendidikan
if (!isset($koneksi)) require_once 'koneksi.php';

$msg = '';
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
}

// PERBAIKAN: Menggunakan s.nama karena itu nama kolom yang benar di database
$query = "SELECT p.*, s.nama AS level_nama 
          FROM tb_input p 
          LEFT JOIN tb_sekolah s ON p.idlevel = s.id 
          ORDER BY p.tahun_lulus ASC";

$data = $koneksi->query($query);
?>

<div class="page-content">
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="page-title mb-0">
                <i class="fas fa-school me-2 text-primary"></i>Data Studies
            </h2>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="index.php?page=produk_tambah" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Tambah Studies
                </a>
            <?php endif; ?>
        </div>
        <hr>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-success alert-dismissible">
            <i class="fas fa-check-circle me-1"></i><?= $msg ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered shadow-sm">
            <thead class="table-primary">
                <tr>
                    <th width="50" class="text-center">No</th>
                    <th>Nama Sekolah/Institusi</th>
                    <th width="100" class="text-center">Level</th>
                    <th width="90" class="text-center">Tahun Lulus</th>
                    <th>Keterangan</th>
                    <th width="80" class="text-center">Foto</th>
                    <?php if (isset($_SESSION['user'])): ?>
                        <th width="200" class="text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                // Cek apakah query berhasil sebelum fetch
                if ($data):
                    while ($row = $data->fetch_assoc()): 
                        $foto_path = 'img/' . ($row['foto_sekolah'] ?? '');
                        $has_foto = !empty($row['foto_sekolah']) && file_exists(__DIR__ . '/img/' . $row['foto_sekolah']);
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                    <td class="text-center">
                        <!-- Menampilkan alias 'level_nama' yang berisi 'nama_level' dari database -->
                        <span class="badge bg-primary"><?= htmlspecialchars($row['level_nama'] ?? '-') ?></span>
                    </td>
                    <td class="text-center"><?= htmlspecialchars($row['tahun_lulus'] ?? '-') ?></td>
                    <td><small><?= htmlspecialchars($row['keterangan'] ?? '') ?></small></td>
                    <td class="text-center">
                        <?php if ($has_foto): ?>
                            <img src="<?= $foto_path ?>" alt="foto" class="img-thumbnail" style="width:45px;height:45px;object-fit:cover;">
                        <?php else: ?>
                            <span class="text-muted small"><i class="fas fa-image"></i></span>
                        <?php endif; ?>
                    </td>
                    <?php if (isset($_SESSION['user'])): ?>
                        <td class="text-center">
                            <a href="index.php?page=produk_detail&id=<?= $row['id'] ?>" class="btn btn-info btn-sm mb-1">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="index.php?page=produk_form&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm mb-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="index.php?page=produk_hapus&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php 
                    endwhile; 
                endif;
                ?>
                
                <?php if (!$data || $data->num_rows === 0): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x d-block mb-2"></i>Belum ada data studies.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
