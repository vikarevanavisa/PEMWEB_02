<?php
// produk_tambah.php - Form Tambah Studies
if (!isset($koneksi)) require_once 'koneksi.php';
$levels = $koneksi->query("SELECT * FROM tb_sekolah ORDER BY id");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = (int)($_POST['idlevel'] ?? 0);
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $tahun_lulus = trim($_POST['tahun_lulus'] ?? '');

    // Validasi idlevel exists
    if (empty($nama) || $idlevel == 0) {
        $error = 'Nama sekolah dan level wajib diisi.';
    } else {
        // Check if idlevel exists in tb_sekolah
        $check_level = $koneksi->query("SELECT id FROM tb_sekolah WHERE id = $idlevel");
        if (!$check_level || !$check_level->num_rows) {
            $error = "Level ID ($idlevel) tidak valid atau tidak ditemukan di database.";
        } else {
            // Handle file upload
            $foto_name = null;
            if (!empty($_FILES['foto_sekolah']['name'])) {
                $ext = strtolower(pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','gif','webp'];
                if (!in_array($ext, $allowed)) {
                    $error = 'Format foto tidak valid. Gunakan: jpg, jpeg, png, gif.';
                } else {
                    $foto_name = 'school_' . time() . '.' . $ext;
                    if (!move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], __DIR__ . '/img/' . $foto_name)) {
                        $error = 'Gagal mengunggah foto. Periksa izin folder img.';
                        $foto_name = null;
                    }
                }
            }

            if (!$error) {
                // DEBUG: Log the values
                error_log("INSERT DEBUG - nama: '$nama', idlevel: $idlevel, keterangan: '$keterangan', tahun_lulus: '$tahun_lulus', foto_sekolah: '$foto_name'");

                $stmt = $koneksi->prepare("INSERT INTO tb_input (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?,?,?,?,?)");
                $stmt->bind_param('sisss', $nama, $idlevel, $keterangan, $tahun_lulus, $foto_name);
                if ($stmt->execute()) {
                    $_SESSION['msg'] = 'Data studies berhasil ditambahkan!';
                    echo "<script>window.location='index.php?page=produk_list';</script>";
                    exit;
                } else {
                    $error = 'Gagal menyimpan: ' . $koneksi->error;
                    error_log("INSERT ERROR: " . $koneksi->error);
                }
            }
        }
    }
}  // Tutup if (POST)
?>
<div class="page-content">
    <div class="page-header mb-4">
        <h2 class="page-title">
            <i class="fas fa-plus-circle me-2 text-primary"></i>Tambah Studies
        </h2>
        <hr>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-school me-2"></i>Form Tambah Data Pendidikan
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?page=produk_tambah" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Sekolah / Institusi <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   placeholder="Contoh: SDN 01 Merdeka"
                                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Level / Jenjang <span class="text-danger">*</span></label>
                            <select name="idlevel" class="form-select" required>
                                <option value="">-- Pilih Level --</option>
                                <?php
                                $levels->data_seek(0);
                                while ($lv = $levels->fetch_assoc()):
                                ?>
                                <option value="<?= $lv['id'] ?>"
                                    <?= (isset($_POST['idlevel']) && $_POST['idlevel'] == $lv['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lv['nama']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tahun Lulus</label>
                            <input type="number" name="tahun_lulus" class="form-control"
                                   placeholder="Contoh: 2021" min="1990" max="2099"
                                   value="<?= htmlspecialchars($_POST['tahun_lulus'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"
                                      placeholder="Deskripsi singkat tentang sekolah ini..."><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Sekolah</label>
                            <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Maks. 2MB.</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Simpan
                            </button>
                            <a href="index.php?page=produk_list" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>