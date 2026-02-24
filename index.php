<?php
session_start();

if(!isset($_SESSION['username'])){
    echo "<script>alert('Silakan login dulu'); window.location='login.php';</script>";
    exit;
}
?>



<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>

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

<nav class="navbar navbar-expand-lg bg-transparent">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php" style="font-family: 'BBH Bartle', sans-serif; font-size: 3rem;">
      PRAK<br>WEB
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link" href="index.php?page=Home" style="font-family: 'Fjalla One'; font-size: 1.5rem;">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?page=Profil" style="font-family: 'Fjalla One'; font-size: 1.5rem;">Profil</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?page=Kontak" style="font-family: 'Fjalla One'; font-size: 1.5rem;">Kontak</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?page=Berita" style="font-family: 'Fjalla One'; font-size: 1.5rem;">Berita</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="dosen/" style="font-family: 'Fjalla One'; font-size: 1.5rem;">Dosen</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="mahasiswa/" style="font-family: 'Fjalla One'; font-size: 1.5rem;">Mahasiswa</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?page=Galeri" style="font-family: 'Fjalla One'; font-size: 1.5rem;">Galeri</a>
        </li>

        <li class="nav-item">
          <a class="nav-link btn btn-danger btn-sm" href="logout.php" style="font-family: 'Fjalla One'; font-size: 1.5rem;">logout</a>
        </li>

        <li class="nav-item">
          <span class="text-white" style="font-family: 'Fjalla One'; font-size: 1.5rem;">Login sebagai: <?= $_SESSION['username']; ?></span>
        </li>

      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
  
<?php
$direktori = __DIR__ . "/content";

$page = $_GET['page'] ?? 'Home';
$allowed_pages = [
  'Home',
  'Profil',
  'Kontak',
  'Berita',
  'Galeri'
];

$file = "$direktori/$page.php";

if (in_array($page, $allowed_pages) && file_exists($file)) {
    include $file;
} else {
    include "$direktori/Home.php";
}

?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
