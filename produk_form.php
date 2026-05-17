<?php
// produk_form.php - Edit Studies
if (!isset($koneksi)) require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

if (!$id) {
    echo "<script>window.location='index.php?page=produk_list';</script>";
    exit;
}

$res = $koneksi->query("SELECT * FROM tb_input WHERE id = $id");
if (!$res || !$res->num_rows) {
    $_SESSION['msg'] = 'Data tidak ditemukan.';
    echo "<script>window.location='index.php?page=produk_list';</script>";
    exit;
}
$row = $res->fetch_assoc();
$levels = $koneksi->query("SELECT * FROM tb_sekolah ORDER BY id");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = (int)($_POST['idlevel'] ?? 0);
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $tahun_lulus = trim($_POST['tahun_lulus'] ?? '');

    if (empty($nama) || $idlevel == 0) {
        $error = 'Nama sekolah dan level wajib diisi.';
    } else {
        $foto_name = $row['foto_sekolah']; // keep existing
        if (!empty($_FILES['foto_sekolah']['name'])) {
            $ext = strtolower(pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $allowed)) {
                $error = 'Format foto tidak valid.';
            } else {
                if ($foto_name && file_exists(__DIR__ . '/img/' . $foto_name)) {
                    unlink(__DIR__ . '/img/' . $foto_name);
                }
                $foto_name = 'school_' . time() . '.' . $ext;
                if (!move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], __DIR__ . '/img/' . $foto_name)) {
                    $error = 'Gagal mengunggah foto. Periksa izin folder img.';
                    $foto_name = $row['foto_sekolah'];
                }
            }
        }

        if (!$error) {
            $stmt = $koneksi->prepare("UPDATE tb_input SET nama=?, idlevel=?, keterangan=?, tahun_lulus=?, foto_sekolah=? WHERE id=?");
            $stmt->bind_param('sisssi', $nama, $idlevel, $keterangan, $tahun_lulus, $foto_name, $id);
            if ($stmt->execute()) {
                $_SESSION['msg'] = 'Data studies berhasil diperbarui!';
                echo "<script>window.location='index.php?page=produk_list';</script>";
                exit;
            } else {
                $error = 'Gagal menyimpan: ' . $koneksi->error;
            }
        }
    }
    $row = array_merge($row, $_POST);
}
?>
<div class="page-content">
    <div class="page-header mb-4">
        <h2 class="page-title">
            <i class="fas fa-edit me-2 text-warning"></i>Edit Studies
        </h2>
        <hr>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-school me-2"></i>Form Edit Data Pendidikan
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?page=produk_form&id=<?= $id ?>" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Sekolah / Institusi <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($row['nama']) ?>" required>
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
                                    <?= ($row['idlevel'] == $lv['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lv['nama']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tahun Lulus</label>
                            <input type="number" name="tahun_lulus" class="form-control"
                                   min="1990" max="2099"
                                   value="<?= htmlspecialchars($row['tahun_lulus']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"><?= htmlspecialchars($row['keterangan']) ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Sekolah</label>
                            <?php if (!empty($row['foto_sekolah']) && file_exists('img/'.$row['foto_sekolah'])): ?>
                                <div class="mb-2">
                                    <img src="img/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                                         alt="foto" class="img-thumbnail" style="height:80px;">
                                    <small class="text-muted ms-2">Foto saat ini</small>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
                            <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>Update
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