<?php
include("db.php");

$id = $_GET["id"];

$sorgu = mysqli_query($baglanti,
"SELECT * FROM Yorum WHERE Yorum_id=$id");

$yorum = mysqli_fetch_assoc($sorgu);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Yorum Düzenle</title>
</head>
<body>

<h2>Yorum Düzenle</h2>

<form action="YorumGuncelle.php" method="POST">

<input type="hidden"
name="yorum_id"
value="<?= $yorum["Yorum_id"] ?>">

<textarea name="icerik" rows="5" cols="50"><?= $yorum["Icerik"] ?></textarea>

<br><br>

<button type="submit">
Güncelle
</button>

</form>

</body>
</html>