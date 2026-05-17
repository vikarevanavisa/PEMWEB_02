<?php
session_start();
ob_start();
require_once 'koneksi.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Pages that require login
$protected = ['produk_list', 'produk_form', 'produk_tambah', 'produk_hapus', 'jenis_list', 'jenis_form'];

if (in_array($page, $protected) && !isset($_SESSION['user'])) {
    echo "<script>
        alert('Anda harus login terlebih dahulu!');
        window.location='index.php?page=login';
      </script>";
exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Vika</title>

    <!-- Bootstrap CSS (Bootswatch Flatly) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.2/flatly/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container-fluid main-wrapper">
    <div class="row">
        <!-- Sidebar: 3 grid -->
        <div class="col-md-3 sidebar-col">
            <?php include 'sidebar.php'; ?>
        </div>
        <!-- Main Content: 9 grid -->
        <div class="col-md-9 main-col">
            <?php
            switch ($page) {
                case 'home':         include 'home.php'; break;
                case 'about':        include 'about.php'; break;
                case 'contact':      include 'contact.php'; break;
                case 'login':        include 'login.php'; break;
                case 'logout':       include 'logout.php'; break;
                case 'jenis_list':   include 'jenis_list.php'; break;
                case 'jenis_form':   include 'jenis_form.php'; break;
                case 'produk_list':  include 'produk_list.php'; break;
                case 'produk_form':  include 'produk_form.php'; break;
                case 'produk_tambah':include 'produk_tambah.php'; break;
                case 'produk_detail':include 'produk_detail.php'; break;
                case 'produk_hapus': include 'produk_hapus.php'; break;
                case 'produk_simpan':include 'produk_simpan.php'; break;
                default:             include 'home.php'; break;
            }
            ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="js/script.js"></script>
</body>
</html>