<?php
session_start();
require 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM pengguna WHERE username=:username AND password=:password";
$stmt = $con->prepare($sql);
$stmt->execute([
    ':username' => $username,
    ':password' => $password
]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if($data){
    $_SESSION['username'] = $data['username'];
    $_SESSION['level']    = $data['level'];

    header("Location: index.php");
} else {
    echo "<script>alert('Login gagal'); window.location='login.php';</script>";
}
