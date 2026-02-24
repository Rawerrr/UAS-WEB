<?php
require '../koneksi.php';

$sql = "UPDATE mahasiswa 
        SET NIM=:nim, NAMA=:nama, ALAMAT=:alamat
        WHERE NIM=:nim_lama";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nim' => $_POST['nim'],
    ':nama' => $_POST['nama'],
    ':alamat' => $_POST['alamat'],
    ':no_hp' => $_POST['no_hp'],
    ':nim_lama' => $_POST['nim_lama']
]);

header("Location: index.php");
exit;
?>
