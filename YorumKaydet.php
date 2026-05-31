<?php
session_start();
include("db.php");

if(!isset($_SESSION["kullanici_id"])){
    die("login yok");
}

$kullanici_id = $_SESSION["kullanici_id"];

if(!$kullanici_id){
    die("kullanici_id boş");
}

$Yazi_id = $_POST["Yazi_id"];
$Icerik = $_POST["Icerik"];

$sql = "INSERT INTO Yorum(Icerik,kullanici_id,Yazi_id,Yorum_tarihi)
VALUES(
'$Icerik',
'$kullanici_id',
'$Yazi_id',
NOW()
)";

$result = mysqli_query($baglanti,$sql);

if(!$result){
    die(mysqli_error($baglanti));
}

header("Location:YaziDetay.php?id=".$Yazi_id);
exit;
?>