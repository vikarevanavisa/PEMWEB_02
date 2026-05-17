<?php
// Test file - verify insert works
require_once 'koneksi.php';

$test_data = [
    'nama' => 'Test School',
    'idlevel' => 1,
    'keterangan' => 'This is a test',
    'tahun_lulus' => 2025,
    'foto_sekolah' => null
];

$stmt = $koneksi->prepare("INSERT INTO tb_input (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?,?,?,?,?)");
$stmt->bind_param('sisss', $test_data['nama'], $test_data['idlevel'], $test_data['keterangan'], $test_data['tahun_lulus'], $test_data['foto_sekolah']);

if ($stmt->execute()) {
    echo "✅ INSERT berhasil!";
} else {
    echo "❌ Error: " . $stmt->error;
}

// Query all data
$result = $koneksi->query("SELECT p.*, s.nama as level_nama FROM tb_input p LEFT JOIN tb_sekolah s ON p.idlevel = s.id ORDER BY p.id");
echo "\n\n📋 Data di tb_input:\n";
while ($row = $result->fetch_assoc()) {
    echo $row['id'] . " | " . $row['nama'] . " | " . $row['level_nama'] . "\n";
}
?>
