<?php
require '../koneksi.php';

$sql = "UPDATE dosen 
        SET NID=:nid, NAMA=:nama, ALAMAT=:alamat
        WHERE NID=:nid_lama";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nid' => $_POST['nid'],
    ':nama' => $_POST['nama'],
    ':alamat' => $_POST['alamat'],
    ':nid_lama' => $_POST['nid_lama']
]);

header("Location: index.php");
exit;
?>
