<?php
session_start();
include("db.php");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Blog Sistemi</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f4f6f8;
        margin: 0;
        color: #1f2937;
    }

    .header {
        background: #1f2937;
        color: white;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header a {
        color: white;
        text-decoration: none;
        margin-left: 15px;
        font-size: 14px;
    }

    .container {
        width: 900px;
        margin: 30px auto;
    }

    .section {
        margin-bottom: 40px;
    }

    h2 {
        font-size: 22px;
        color: #1f2937;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 8px;
        margin-bottom: 20px;
    }

    .card {
        background: white;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .yazi-baslik {
        color: #1f2937;
        font-size: 20px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 10px;
    }
    
    .yazi-baslik:hover {
        color: #2563eb;
    }

    p {
        color: #4b5563;
        line-height: 1.6;
        font-size: 15px;
        margin-bottom: 15px;
    }

    .devam-link {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
    }

    .devam-link:hover {
        text-decoration: underline;
    }

    .meta-bilgi {
        color: #9ca3af;
        font-size: 13px;
    }

   
    .kullanici-kart {
        background: white;
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-duzenle { color: #2563eb; text-decoration: none; font-weight: 600; margin-right: 10px; }
    .btn-sil { color: #dc2626; text-decoration: none; font-weight: 600; }
</style>
</head>

<body>

<div class="header">
    <div><a href="index.php" style="font-weight:600; font-size:18px; margin-left:0;">📘 Blog Sistemi</a></div>

    <div>
        <?php if(isset($_SESSION["kullanici_id"])) { ?>
            <?php if($_SESSION["rol"] == "yazar") { ?>
                <a href="YaziEkle.php" style="background:#2563eb; padding:8px 15px; border-radius:5px;">+ Yazı Ekle</a>
            <?php } ?>
            <a href="logout.php">Çıkış Yap</a>
        <?php } else { ?>
         
            <a href="KullaniciEkle.php">Kayıt Ol</a>
<a href="login.php">Giriş Yap</a>

        <?php } ?>
    </div>
</div>

<div class="container">

    <div class="section">
        <h2>📝 Son Yazılar</h2>

        <?php
        $sql = "SELECT * FROM Yazi ORDER BY Yazi_id DESC";
        $result = mysqli_query($baglanti, $sql);

        while($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="card">
                <a class="yazi-baslik" href="yazidetay.php?id=<?= $row["Yazi_id"] ?>">
                    <?= htmlspecialchars($row["Baslik"]) ?>
                </a>
                
                <p>
                    <?= mb_substr(htmlspecialchars($row["Icerik"]), 0, 180) ?>... 
                    <a class="devam-link" href="yazidetay.php?id=<?= $row["Yazi_id"] ?>">Devamını Oku →</a>
                </p>
                
                <div class="meta-bilgi">
                    📅 Tarih: <?= $row["Yayin_tarihi"] ?> | 👀 Görüntülenme: <?= $row["Goruntuleme_sayisi"] ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <div class="section">
        <h2>👤 Sistemdeki Kullanıcılar</h2>

        <?php
        $sql2 = "SELECT * FROM Kullanici";
        $result2 = mysqli_query($baglanti, $sql2);

        while($k = mysqli_fetch_assoc($result2)) {
        ?>
            <div class="kullanici-kart">
                <div>
                    <strong><?= htmlspecialchars($k["kullanici_ad"] . " " . $k["kullanici_soyad"]) ?></strong> 
                    <span style="color:#6b7280; font-size:13px;">(<?= htmlspecialchars($k["kullanici_rol"]) ?>)</span>
                    <br><span style="color:#9ca3af; font-size:13px;"><?= htmlspecialchars($k["kullanici_posta"]) ?></span>
                </div>
                <div>
                    <a class="btn-duzenle" href="KullaniciDuzenle.php?id=<?= $k["kullanici_id"] ?>">Düzenle</a>
                    <a class="btn-sil" href="KullaniciSil.php?id=<?= $k["kullanici_id"] ?>" onclick="return confirm('Silmek istiyor musunuz?')">Sil</a>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>