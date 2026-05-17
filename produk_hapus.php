<?php
// produk_hapus.php - Delete Studies
// session_start() sudah dipanggil di index.php
if (!isset($koneksi)) require_once 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Get photo to delete
    $res = $koneksi->query("SELECT foto_sekolah FROM tb_input WHERE id = $id");
    if ($res && $res->num_rows) {
        $row = $res->fetch_assoc();
        if (!empty($row['foto_sekolah']) && file_exists(__DIR__ . '/img/' . $row['foto_sekolah'])) {
            unlink(__DIR__ . '/img/' . $row['foto_sekolah']);
        }
    }
    $koneksi->query("DELETE FROM tb_input WHERE id = $id");
    $_SESSION['msg'] = 'Data studies berhasil dihapus.';
}

header('Location: index.php?page=produk_list');
exit;
?>