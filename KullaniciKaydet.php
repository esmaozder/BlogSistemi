<?php
session_start();
include("db.php");

$ad = $_POST["kullanici_ad"];
$soyad = $_POST["kullanici_soyad"];
$posta = $_POST["kullanici_posta"];
$sifre = $_POST["kullanici_sifre"];
$rol = $_POST["kullanici_rol"];

$sql = "INSERT INTO kullanici 
(kullanici_ad, kullanici_soyad, kullanici_posta, kullanici_sifre, kullanici_rol)
VALUES 
('$ad', '$soyad', '$posta', '$sifre', '$rol')";

$kullanici_id = mysqli_insert_id($baglanti);

$_SESSION["kullanici_id"] = $kullanici_id;
$_SESSION["rol"] = $rol;

header("Location:login.php");
exit;

?>
