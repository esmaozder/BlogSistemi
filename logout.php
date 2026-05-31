<?php
session_start();

$_SESSION = [];
session_destroy();

header("Location: KullaniciEkle.php");
exit;
?>