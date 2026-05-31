<?php
include("db.php");

$id = $_GET["id"];

$sorgu = mysqli_query($baglanti,
"SELECT * FROM Kullanici WHERE kullanici_id = $id");

$veri = mysqli_fetch_assoc($sorgu);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kullanıcı Güncelle</title>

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

    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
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

    label {
        font-size: 14px;
        color: #333;
    }

</style>
</head>

<body>

<div class="header">
    👤 Kullanıcı Güncelle
</div>

<div class="container">

<div class="card">

<form action="KullaniciGuncelleme.php" method="POST">

<input type="hidden" name="id"
value="<?php echo $veri["kullanici_id"]; ?>">

<label>Ad</label>
<input type="text" name="kullanici_ad"
value="<?php echo $veri["kullanici_ad"]; ?>">

<label>Soyad</label>
<input type="text" name="kullanici_soyad"
value="<?php echo $veri["kullanici_soyad"]; ?>">

<label>Email</label>
<input type="text" name="kullanici_posta"
value="<?php echo $veri["kullanici_posta"]; ?>">

<label>Şifre</label>
<input type="text" name="kullanici_sifre"
value="<?php echo $veri["kullanici_sifre"]; ?>">

<label>Rol</label>
<input type="text" name="kullanici_rol"
value="<?php echo $veri["kullanici_rol"]; ?>">

<button type="submit">Güncelle</button>

</form>

</div>

</div>

</body>
</html>