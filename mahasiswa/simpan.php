<?php
require '../koneksi.php';

$nim    = $_POST['nim'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_hp  = $_POST['no_hp'];
$sql = "INSERT INTO mahasiswa (NIM, NAMA, ALAMAT, NO_HP)
        VALUES (:nim, :nama, :alamat, :no_hp)";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nim' => $nim,
    ':nama' => $nama,
    ':alamat' => $alamat,
    ':no_hp' => $no_hp
]);

header("Location: index.php");
exit;
?>
