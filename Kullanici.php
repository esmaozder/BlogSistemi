<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kullanıcılar</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 0;
    }

    .header {
        background: #1f2937;
        color: white;
        padding: 15px;
        font-size: 18px;
    }

    .container {
        width: 800px;
        margin: 30px auto;
    }

    .card {
        background: white;
        padding: 15px;
        margin-bottom: 12px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .name {
        font-weight: 600;
        font-size: 18px;
    }

    .info {
        margin-top: 5px;
        color: #555;
        font-size: 14px;
    }

    a {
        text-decoration: none;
        margin-right: 10px;
        font-size: 14px;
    }

    .sil {
        color: red;
    }

    .duzenle {
        color: blue;
    }

</style>
</head>

<body>
<div class="header">
    <div>
        <a href="index.php" style="font-weight:600; font-size:18px; text-decoration: none; color: white;">📘 Blog Sistemi</a>
    </div>

    <div>
        <a href="index.php" style="color: white; text-decoration: none; margin-left: 15px; font-size: 14px; font-weight: 600;">🏠 Ana Sayfa</a>
    </div>
</div>
<div class="header">
    👤 Kullanıcı Listesi
</div>

<div class="container">

<?php

$sorgu = mysqli_query($baglanti,"SELECT * FROM Kullanici");

while($veri = mysqli_fetch_assoc($sorgu)) {
?>

<div class="card">

    <div class="name">
        <?= $veri["kullanici_ad"] . " " . $veri["kullanici_soyad"] ?>
    </div>

    <div class="info">
        📧 <?= $veri["kullanici_posta"] ?> <br>
        🔐 <?= $veri["kullanici_sifre"] ?> <br>
        👤 <?= $veri["kullanici_rol"] ?>
    </div>

    <br>

    <a class="sil" href="KullaniciSil.php?id=<?= $veri["kullanici_id"] ?>">Sil</a>
    <a class="duzenle" href="KullaniciDuzenle.php?id=<?= $veri["kullanici_id"] ?>">Düzenle</a>

</div>

<?php } ?>

</div>

</body>
</html>








