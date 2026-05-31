<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Yazılar</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f4f6f8;
        margin: 0;
    }

    .header {
        background: #1f2937;
        color: white;
        padding: 15px;
        text-align: center;
        font-size: 18px;
    }

    .container {
        width: 700px;
        margin: 40px auto;
    }

    .search-box {
        margin-bottom: 20px;
    }

    input {
        padding: 10px;
        width: 70%;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-family: 'Inter', sans-serif;
    }

    button.search {
        padding: 10px 15px;
        background: #1f2937;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .card {
        background: white;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .title {
        font-weight: 600;
        font-size: 18px;
    }

    .content {
        margin-top: 8px;
        color: #444;
    }

    .btn {
        display: inline-block;
        padding: 6px 10px;
        margin-right: 5px;
        margin-top: 10px;
        border-radius: 5px;
        font-size: 13px;
        text-decoration: none;
        color: white;
    }

    .detay { background: #ddf63b; }
    .duzenle { background: #0be9f5; }
    .sil { background: #4aef44; }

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
    📝 Yazılar
</div>

<div class="container">

<form method="GET" class="search-box">
    <input type="text" name="arama" placeholder="Başlık ara">
    <button class="search" type="submit">Bul</button>
</form>

<?php

$arama = $_GET["arama"] ?? "";

if($arama != ""){
    $sql = "SELECT * FROM Yazi WHERE Baslik LIKE '%$arama%'";
} else {
    $sql = "SELECT * FROM Yazi";
}

$sorgu = mysqli_query($baglanti, $sql);

while($veri = mysqli_fetch_assoc($sorgu)) {
?>

<div class="card">

    <div class="title"><?= $veri["Baslik"] ?></div>

    <div class="content">
        <?= $veri["Icerik"] ?><br><br>

        📅 <?= $veri["Yayin_tarihi"] ?><br>
        👁 <?= $veri["Goruntuleme_sayisi"] ?>
    </div>

    
    <a class="btn detay" href="YaziDetay.php?id=<?= $veri['Yazi_id'] ?>">Detay</a>

    <a class="btn duzenle" href="YaziDuzenleme.php?id=<?= $veri['Yazi_id'] ?>">Düzenle</a>

    <a class="btn sil" href="YaziSil.php?id=<?= $veri['Yazi_id'] ?>">Sil</a>

</div>

<?php } ?>

</div>

</body>


</html>