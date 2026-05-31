<?php
include("db.php");

$id = $_GET["id"];
$Yazi_id = $_GET["yazi_id"];

mysqli_query($baglanti,
"DELETE FROM Yorum WHERE yorum_id=$id");

header("Location: YaziDetay.php?id=".$Yazi_id);
exit;
?>