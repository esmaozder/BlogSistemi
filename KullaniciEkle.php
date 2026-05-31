<?php 
session_start();
include("db.php"); 


ini_set('display_errors', 1);
error_reporting(E_ALL);


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Formdan gelen verileri güvenli bir şekilde alalım
    $ad = isset($_POST["kullanici_ad"]) ? trim($_POST["kullanici_ad"]) : "";
    $soyad = isset($_POST["kullanici_soyad"]) ? trim($_POST["kullanici_soyad"]) : "";
    $posta = isset($_POST["kullanici_posta"]) ? trim($_POST["kullanici_posta"]) : "";
    $sifre = isset($_POST["kullanici_sifre"]) ? trim($_POST["kullanici_sifre"]) : "";
    $rol = isset($_POST["kullanici_rol"]) ? trim($_POST["kullanici_rol"]) : "okuyucu";

    
    if ($ad == "" || $soyad == "" || $posta == "" || $sifre == "") {
        die("Lütfen tüm alanları doldurun!");
    }

    
    $sql = "INSERT INTO Kullanici (kullanici_ad, kullanici_soyad, kullanici_posta, kullanici_sifre, kullanici_rol) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($baglanti, $sql);

    if ($stmt) {
       
        mysqli_stmt_bind_param($stmt, "sssss", $ad, $soyad, $posta, $sifre, $rol);
        
       
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($baglanti);
            
            
            header("Location: login.php?kayit=basarili");
            exit;
        } else {
            die("Veritabanı kayıt hatası: " . mysqli_stmt_error($stmt));
        }
    } else {
        die("SQL Hazırlama Hatası (Sütun isimlerini kontrol et): " . mysqli_error($baglanti));
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kullanıcı Ekle</title>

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
        width: 400px;
        margin: 40px auto;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    label {
        font-size: 14px;
        color: #333;
        font-weight: 600;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    button {
        width: 100%;
        padding: 10px;
        background: #1f2937;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        font-weight: 600;
    }

    button:hover {
        background: #374151;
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
    ➕ Kullanıcı Ekle
</div>

<div class="container">
    <div class="card">
        
        <form action="" method="POST">

            <label>Ad</label>
            <input type="text" name="kullanici_ad" required>

            <label>Soyad</label>
            <input type="text" name="kullanici_soyad" required>

            <label>Email</label>
            <input type="email" name="kullanici_posta" required>

            <label>Şifre</label>
            <input type="text" name="kullanici_sifre" required>

            <label>Rol</label>
            <input type="text" name="kullanici_rol" required>

            <button type="submit">Kaydet</button>

        </form>

    </div>
</div>

</body>
</html>