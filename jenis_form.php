<?php
// jenis_form.php
if (!isset($koneksi)) require_once 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$action = $_GET['action'] ?? 'tambah';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = ['id' => '', 'nama' => ''];
$error = '';

if ($action === 'hapus' && $id > 0) {
    $cek = $koneksi->query("SELECT COUNT(*) as total FROM tb_input WHERE idlevel = $id");
    $c = $cek->fetch_assoc();
    if ($c['total'] > 0) {
        $_SESSION['msg'] = 'Gagal! Level ini sedang digunakan oleh data studies.';
    } else {
        $koneksi->query("DELETE FROM tb_sekolah WHERE id = $id");
        $_SESSION['msg'] = 'Level berhasil dihapus.';
    }
    header('Location: index.php?page=jenis_list');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    if (empty($nama)) {
        $error = 'Nama level tidak boleh kosong.';
    } else {
        if ($id > 0) {
            $stmt = $koneksi->prepare("UPDATE tb_sekolah SET nama=? WHERE id=?");
            $stmt->bind_param('si', $nama, $id);
            $msg = 'Level berhasil diperbarui.';
        } else {
            $stmt = $koneksi->prepare("INSERT INTO tb_sekolah (nama) VALUES (?)");
            $stmt->bind_param('s', $nama);
            $msg = 'Level berhasil ditambahkan.';
        }
        if ($stmt->execute()) {
            $_SESSION['msg'] = $msg;
            header('Location: index.php?page=jenis_list');
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . $koneksi->error;
        }
    }
}

if ($id > 0) {
    $res = $koneksi->query("SELECT * FROM tb_sekolah WHERE id = $id");
    if ($res && $res->num_rows) {
        $row = $res->fetch_assoc();
    }
}
?>

<!-- FORM SAJA -->
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-layer-group me-2"></i><?= $id ? 'Edit' : 'Tambah' ?> Level
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST" action="index.php?page=jenis_form<?= $id ? '&id='.$id : '' ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Level <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                            <a href="index.php?page=jenis_list" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>