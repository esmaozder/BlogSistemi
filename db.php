<?php

$baglanti = new mysqli(
"localhost",
"root",
"Blackpink",
"Blog_sayfasi"
);

if($baglanti->connect_error)
{
   die("Baglanti Hatasi");
}

?>