<?php 
  try {
    $con = new PDO('mysql:host=localhost;dbname=database_web2', "root", "");
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  }
  catch (PDOException $e) {
    echo "koneksi gagal :", $e->getMessage(),"<br>";
    die();
  }
?>