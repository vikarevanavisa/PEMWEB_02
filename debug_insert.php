<?php
session_start();
require_once 'koneksi.php';

echo "<h1>TEST INSERT - DEBUG</h1>";

// Show available levels
$levels = $koneksi->query("SELECT * FROM tb_sekolah ORDER BY id");
echo "<h2>Available Levels:</h2>";
echo "<ul>";
while ($lv = $levels->fetch_assoc()) {
    echo "<li>ID: " . $lv['id'] . " - Nama: " . htmlspecialchars($lv['nama']) . "</li>";
}
echo "</ul>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>POST Data Received:</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = (int)($_POST['idlevel'] ?? 0);
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $tahun_lulus = trim($_POST['tahun_lulus'] ?? '');
    
    echo "<h2>Parsed Values:</h2>";
    echo "nama: '$nama'<br>";
    echo "idlevel: $idlevel (type: " . gettype($idlevel) . ")<br>";
    echo "keterangan: '$keterangan'<br>";
    echo "tahun_lulus: '$tahun_lulus'<br>";
    
    // Check if idlevel exists
    $check = $koneksi->query("SELECT * FROM tb_sekolah WHERE id = $idlevel");
    echo "<h2>Database Check:</h2>";
    echo "Query: SELECT * FROM tb_sekolah WHERE id = $idlevel<br>";
    echo "Result: " . ($check && $check->num_rows > 0 ? "FOUND" : "NOT FOUND") . "<br>";
    if ($check && $check->num_rows > 0) {
        $row = $check->fetch_assoc();
        echo "Found: ID=" . $row['id'] . ", Nama=" . $row['nama'] . "<br>";
    }
    
    // Try insert
    echo "<h2>Insert Attempt:</h2>";
    $stmt = $koneksi->prepare("INSERT INTO tb_input (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?,?,?,?,?)");
    if (!$stmt) {
        echo "❌ Prepare Failed: " . $koneksi->error;
    } else {
        echo "✅ Prepare OK<br>";
        $foto_name = null;
        $stmt->bind_param('sisss', $nama, $idlevel, $keterangan, $tahun_lulus, $foto_name);
        echo "✅ Bind Param OK<br>";
        if ($stmt->execute()) {
            echo "✅ Execute OK - Insert Successful!<br>";
        } else {
            echo "❌ Execute Failed: " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
}
?>
<h2>Test Form</h2>
<form method="POST">
    <label>Nama:</label>
    <input type="text" name="nama" value="Test School" required>
    <br><br>
    
    <label>ID Level:</label>
    <select name="idlevel" required>
        <option value="">-- Pilih --</option>
        <?php
        $levels = $koneksi->query("SELECT * FROM tb_sekolah ORDER BY id");
        while ($lv = $levels->fetch_assoc()):
        ?>
        <option value="<?= $lv['id'] ?>"><?= $lv['id'] ?> - <?= htmlspecialchars($lv['nama']) ?></option>
        <?php endwhile; ?>
    </select>
    <br><br>
    
    <label>Tahun Lulus:</label>
    <input type="number" name="tahun_lulus" value="2025">
    <br><br>
    
    <label>Keterangan:</label>
    <textarea name="keterangan">Test keterangan</textarea>
    <br><br>
    
    <button type="submit">Test Insert</button>
</form>

<h2>All Data in tb_input</h2>
<?php
$result = $koneksi->query("SELECT p.*, s.nama as level_nama FROM tb_input p LEFT JOIN tb_sekolah s ON p.idlevel = s.id ORDER BY p.id");
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nama</th><th>Level</th><th>Tahun</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>" . $row['id'] . "</td><td>" . $row['nama'] . "</td><td>" . $row['level_nama'] . "</td><td>" . $row['tahun_lulus'] . "</td></tr>";
}
echo "</table>";
?>

