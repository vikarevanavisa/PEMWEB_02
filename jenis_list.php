<?php 
// jenis_list.php
if (!isset($koneksi)) require_once 'koneksi.php';

// --- LOGIKA PROSES (Hapus & Simpan) ---
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    $id = (int)$_GET['id'];
    $koneksi->query("DELETE FROM tb_sekolah WHERE id = $id");
    $_SESSION['msg'] = "Level berhasil dihapus!";
    echo "<script>window.location='index.php?page=jenis_list';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id > 0) {
        $stmt = $koneksi->prepare("UPDATE tb_sekolah SET nama=? WHERE id=?");
        $stmt->bind_param('si', $nama, $id);
    } else {
        $stmt = $koneksi->prepare("INSERT INTO tb_sekolah (nama) VALUES (?)");
        $stmt->bind_param('s', $nama);
    }
    $stmt->execute();
    $_SESSION['msg'] = "Data berhasil disimpan!";
    echo "<script>window.location='index.php?page=jenis_list';</script>";
    exit;
}
?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark m-0"><i class="fas fa-layer-group me-2 text-primary"></i>Data Level</h4>
        <button class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalLevel" onclick="resetForm()">
            <i class="fas fa-plus me-1"></i> Tambah Level
        </button>
    </div>

    <!-- Pesan sukses -->
    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabel -->
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-center">
                            <th class="py-3" width="5%">NO</th>
                            <th class="text-start py-3">NAMA LEVEL</th>
                            <th class="py-3" width="20%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = $koneksi->query("SELECT * FROM tb_sekolah ORDER BY id DESC");
                        while ($data = $query->fetch_assoc()):
                        ?>
                        <tr>
                            <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="icon-box bg-primary-soft text-primary me-3">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($data['nama']); ?></span>
                                </div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-warning border-0" onclick="editLevel(<?= $data['id'] ?>, '<?= addslashes($data['nama']) ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="index.php?page=jenis_list&action=hapus&id=<?= $data['id'] ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus level ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL POPUP (FORM) -->
<div class="modal fade" id="modalLevel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Tambah Level</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="level_id">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">NAMA LEVEL</label>
                        <input type="text" name="nama" id="nama" class="form-control bg-light border-0" placeholder="Contoh: SMA, S1..." required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 8px; }
    .table thead th { border: none; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #8898aa; }
</style>

<script>
function resetForm() {
    document.getElementById('modalTitle').innerText = 'Tambah Level';
    document.getElementById('level_id').value = '';
    document.getElementById('nama').value = '';
}
function editLevel(id, nama) {
    document.getElementById('modalTitle').innerText = 'Edit Level';
    document.getElementById('level_id').value = id;
    document.getElementById('nama').value = nama;
    var myModal = new bootstrap.Modal(document.getElementById('modalLevel'));
    myModal.show();
}
</script>