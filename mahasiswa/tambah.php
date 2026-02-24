<?php require '../koneksi.php'; ?>
<!doctype html>
<html>
<head>
    <title>Tambah Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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

<h3>Tambah Data Mahasiswa</h3>

<form method="POST" action="simpan.php">

    NIM :
    <input type="text" name="nim" class="form-control" required><br>

    Nama :
    <input type="text" name="nama" class="form-control" required><br>

    Alamat :
    <textarea name="alamat" class="form-control" required></textarea><br>

    No HP :
    <textarea name="no_hp" class="form-control" required></textarea><br>

    <button type="submit" class="btn btn-success">Simpan</button>

</form>

</div>
</body>
</html>
