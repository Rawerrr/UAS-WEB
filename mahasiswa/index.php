<?php
session_start();

if($_SESSION['level'] != 'admin'){
    echo "<script>alert('Akses ditolak!'); window.location='../index.php';</script>";
    exit;
}

require '../koneksi.php';
?>


<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../koneksi.php';
?>



<?php require '../koneksi.php'; ?>
<!doctype html>
<html>
<head>
    <title>Data Mahasiswa</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=BBH+Bartle:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap" rel="stylesheet">
  <style>
body {
    background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)),
    url('/prak_web2/asset/bg.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    color: white;
    min-height: 100vh;
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <?php include 'tampil.php'; ?>
</div>

</body>
</html>
