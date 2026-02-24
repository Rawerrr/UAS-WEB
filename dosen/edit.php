<?php
require '../koneksi.php';

$id = $_GET['id'];
$stmt = $con->prepare("SELECT * FROM dosen WHERE NID = :id");
$stmt->execute([':id'=>$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
<h3>Edit Data</h3>

<form method="POST" action="update.php">

<input type="hidden" name="nid_lama" value="<?= $data['NID']; ?>">

NID :
<input type="text" name="nid" value="<?= $data['NID']; ?>" class="form-control"><br>

Nama :
<input type="text" name="nama" value="<?= $data['NAMA']; ?>" class="form-control"><br>

Alamat :
<textarea name="alamat" class="form-control"><?= $data['ALAMAT']; ?></textarea><br>

<button type="submit" class="btn btn-primary">Update</button>

</form>
</div>
