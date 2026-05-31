<?php

include("db.php");


$id = $_GET["id"];

$sql = "DELETE FROM Kullanici WHERE kullanici_id = $id";

mysqli_query($baglanti, $sql);

header("Location: Kullanici.php");
exit;

?>