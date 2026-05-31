<?php

include("db.php");

$id = $_GET["id"];

$sorgu = mysqli_query($baglanti,
"SELECT * FROM Yazi WHERE Yazi_id=$id");

$veri = mysqli_fetch_assoc($sorgu);

?>

<form action="YaziGuncelle.php" method="POST">

<input type="hidden" name="Yazi_id"
value="<?php echo $veri['Yazi_id']; ?>">

Başlık:
<input type="text" name="Baslik"
value="<?php echo $veri['Baslik']; ?>">

<br><br>

İçerik:
<textarea name="Icerik"><?php echo $veri['Icerik']; ?></textarea>

<br><br>

<button type="submit">Güncelle</button>

</form>