
 
<?php

include("db.php");

$id = $_POST["id"];

$ad = $_POST["kullanici_ad"];
$soyad = $_POST["kullanici_soyad"];
$posta =$_POST["kullanici_posta"];
$sifre = $_POST["kullanici_sifre"];
$rol= $_POST["kullanici_rol"];
$sql = "UPDATE Kullanici
SET


kullanici_ad='$ad',
kullanici_soyad='$soyad',
kullanici_posta='$posta',
kullanici_sifre='$sifre',
kullanici_rol='$rol'
WHERE kullanici_id=$id";

mysqli_query($baglanti, $sql);

header("Location: Kullanici.php");
exit;

?>