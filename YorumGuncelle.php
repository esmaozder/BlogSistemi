<?php
include("db.php");

$id = $_POST["yorum_id"];
$icerik = $_POST["icerik"];

$sql = "UPDATE Yorum
SET Icerik='$icerik'
WHERE Yorum_id=$id";

mysqli_query($baglanti, $sql);

header("Location: index.php");
exit;
?>