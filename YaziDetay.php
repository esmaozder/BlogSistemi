<?php
session_start();
include("db.php");

$id = $_GET["id"];


$yazi = mysqli_query($baglanti,
"SELECT * FROM Yazi WHERE Yazi_id=$id");

$y = mysqli_fetch_assoc($yazi);


mysqli_query($baglanti,
"UPDATE Yazi 
SET Goruntuleme_sayisi = Goruntuleme_sayisi + 1 
WHERE Yazi_id=$id");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Yazı Detay</title>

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
    }

    .container {
        width: 700px;
        margin: 40px auto;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .title {
        font-size: 22px;
        font-weight: 600;
    }

    .content {
        margin-top: 10px;
        color: #444;
        line-height: 1.6;
    }

    .meta {
        margin-top: 10px;
        font-size: 13px;
        color: gray;
    }

    .comment-box {
        background: white;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    textarea {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-family: 'Inter', sans-serif;
    }

    button {
        margin-top: 10px;
        padding: 10px;
        width: 100%;
        border: none;
        border-radius: 6px;
        background: #1f2937;
        color: white;
        cursor: pointer;
    }

    button:hover {
        background: #374151;
    }

    .danger {
        color: red;
        text-decoration: none;
        font-size: 13px;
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
    📰 Yazı Detayı
</div>

<div class="container">


<div class="card">

    <div class="title"><?= $y["Baslik"] ?></div>

    <div class="content">
        <?= $y["Icerik"] ?>
    </div>

    <div class="meta">
        📅 <?= $y["Yayin_tarihi"] ?> <br>
        👁 <?= $y["Goruntuleme_sayisi"] + 1 ?>
    </div>

</div>

<div class="card">

<h3>💬 Yazı Yorumlar</h3>

<?php
$yorumlar = mysqli_query($baglanti,
"SELECT * FROM Yorum WHERE Yazi_id=$id");

while($yorm = mysqli_fetch_assoc($yorumlar)) {
?>

<div class="comment-box">

    <?= $yorm["Icerik"] ?><br><br>

    <small><?= $yorm["Yorum_tarihi"] ?></small><br>

<a style="color: blue; text-decoration: none; font-size: 13px; font-weight: 600; margin-right: 10px;" href="YorumDuzenleme.php?id=<?= $yorm["Yorum_id"] ?>&yazi_id=<?= $id ?>">
    Düzenle
</a>

    
    <a class="danger" href="YorumSil.php?id=<?= $yorm["Yorum_id"] ?>&yazi_id=<?= $id ?>">
        Sil
    </a>

</div>

<?php } ?>

</div>


<div class="card">

<?php if(!isset($_SESSION["kullanici_id"])) { ?>

    <b>Yorum yapmak için giriş yap</b>

<?php } else if($_SESSION["rol"] == "misafir") { ?>

    <b>Misafir yorum yapamaz</b>

<?php } else { ?>

    <h3>✍️ Yorum Yap</h3>

    <form action="YorumKaydet.php" method="POST">

        <input type="hidden" name="Yazi_id" value="<?= $id ?>">

        <textarea name="Icerik" rows="4"></textarea>

        <button type="submit">Gönder</button>

    </form>

<?php } ?>

</div>

</div>

</body>
</html>