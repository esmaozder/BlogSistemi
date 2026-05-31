<?php
session_start();
include("db.php");

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $kullanici = $_POST["kullanici"] ?? "";
    $sifre = $_POST["sifre"] ?? "";

    $sql = "SELECT * FROM Kullanici 
            WHERE kullanici_posta = '$kullanici' 
            AND kullanici_sifre = '$sifre'";

    $result = mysqli_query($baglanti, $sql);

    if(mysqli_num_rows($result) == 0) {
        $hata = "Kullanıcı bulunamadı!";
    } else {

        $row = mysqli_fetch_assoc($result);

        $_SESSION["kullanici_id"] = $row["kullanici_id"];
        $_SESSION["rol"] = $row["kullanici_rol"];

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Giriş</title>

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
        width: 350px;
        margin: 80px auto;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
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

    .error {
        color: red;
        margin-bottom: 10px;
        font-size: 14px;
    }

</style>
</head>

<body>

<div class="header">
    🔐 Giriş Yap
</div>

<div class="container">

<div class="card">

<?php if(isset($hata)) { ?>
    <div class="error"><?= $hata ?></div>
<?php } ?>

<form method="POST">

    <input type="text" name="kullanici" placeholder="E-posta">
    <input type="password" name="sifre" placeholder="Şifre">

    <button type="submit">Giriş Yap</button>

</form>

</div>

</div>

</body>
</html>