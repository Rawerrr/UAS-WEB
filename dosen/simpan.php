<?php
require '../koneksi.php';

$nid    = $_POST['nid'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];

$sql = "INSERT INTO dosen (NID, NAMA, ALAMAT)
        VALUES (:nid, :nama, :alamat)";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nid' => $nid,
    ':nama' => $nama,
    ':alamat' => $alamat
]);

header("Location: index.php");
exit;
?>
