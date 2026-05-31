<?php
session_start();
include("db.php");

// login kontrol
if(!isset($_SESSION["kullanici_id"])) {
    die("Önce giriş yapmalısın!");
}

if($_SESSION["rol"] != "yazar") {
    die("Yetkin yok!");
}

// form verileri
$baslik = $_POST["baslik"] ?? "";
$icerik = $_POST["icerik"] ?? "";

if($baslik == "" || $icerik == "") {
    die("Boş bırakma!");
}

$kullanici_id = $_SESSION["kullanici_id"];
$tarih = date("Y-m-d");

// insert
$sql = "INSERT INTO Yazi 
(Baslik, Icerik, kullanici_id, Yayin_tarihi, Goruntuleme_sayisi)
VALUES 
('$baslik', '$icerik', '$kullanici_id', '$tarih', 0)";

if(mysqli_query($baglanti, $sql)) {
    header("Location: Yazi.php");
    exit;
} else {
    echo mysqli_error($baglanti);
}
?>