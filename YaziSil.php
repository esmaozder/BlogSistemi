<?php

include("db.php");

$id = $_GET["id"];

$sql = "DELETE FROM Yazi WHERE Yazi_id = $id";

mysqli_query($baglanti, $sql);

header("Location: Yazi.php");
exit;

?>