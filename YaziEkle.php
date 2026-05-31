<?php
session_start();

if(!isset($_SESSION["kullanici_id"])) {
    die("Önce giriş yapmalısın!");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Yeni Yazı Ekle</title>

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
        font-size: 18px;
        text-align: center;
    }

    .container {
        width: 500px;
        margin: 60px auto;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    label {
        font-size: 14px;
        color: #333;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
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
    }

    button:hover {
        background: #374151;
    }

</style>
</head>

<body>

<div class="header">
    ✍️ Yeni Yazı Ekle
</div>

<div class="container">

<div class="card">

<form action="YaziKaydet.php" method="POST">

    <label>Yazı Başlığı</label>
    <input type="text" name="baslik" required>

    <label>Yazı İçeriği</label>
    <textarea name="icerik" rows="10" required></textarea>

    <button type="submit">Yazıyı Kaydet</button>

</form>

</div>

</div>

</body>
</html>