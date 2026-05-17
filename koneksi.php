<?php
// koneksi.php - Database Connection
if (!isset($GLOBALS['koneksi']) || $GLOBALS['koneksi'] === null) {
    $host     = 'localhost';
    $user     = 'root';
    $password = '';
    $dbname   = 'db_porto_vika';

    $GLOBALS['koneksi'] = mysqli_connect($host, $user, $password, $dbname);

    if (!$GLOBALS['koneksi']) {
        die('<div style="color:red; padding:20px; font-family:sans-serif;">
            <h3>Koneksi Database Gagal!</h3>
            <p>' . mysqli_connect_error() . '</p>
        </div>');
    }

    mysqli_set_charset($GLOBALS['koneksi'], 'utf8mb4');
}

// Always expose as $koneksi in current scope
$koneksi = $GLOBALS['koneksi'];
?>
