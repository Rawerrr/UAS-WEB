<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../koneksi.php';

require '../koneksi.php';

$id = $_GET['id'];
$stmt = $con->prepare("SELECT * FROM mahasiswa WHERE NIM = :id");
$stmt->execute([':id'=>$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
<h3>Edit Data</h3>

<form method="POST" action="update.php">

<input type="hidden" name="nim_lama" value="<?= $data['NIM']; ?>">

NIM :
<input type="text" name="nim" value="<?= $data['NIM']; ?>" class="form-control"><br>

Nama :
<input type="text" name="nama" value="<?= $data['NAMA']; ?>" class="form-control"><br>

Alamat :
<textarea name="alamat" class="form-control"><?= $data['ALAMAT']; ?></textarea><br>

No HP :
<textarea name="no_hp" class="form-control"><?= $data['NO_HP']; ?></textarea><br>

<button type="submit" class="btn btn-primary">Update</button>

</form>
</div>
