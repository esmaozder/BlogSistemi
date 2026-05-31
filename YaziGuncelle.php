<?php

include("db.php");

$id = $_POST["Yazi_id"];

$baslik = $_POST["Baslik"];
$icerik = $_POST["Icerik"];

$sql = "UPDATE Yazi
SET
Baslik='$baslik',
Icerik='$icerik'
WHERE Yazi_id=$id";

mysqli_query($baglanti, $sql);

header("Location: Yazi.php");
exit;

?>