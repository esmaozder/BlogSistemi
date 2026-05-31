<?php

include("db.php");

?>

<h1>YAZI ARA</h1>

<form method="GET">

Başlık Ara:
<input type="text" name="arama">

<button type="submit">Bul</button>

</form>

<hr>


<?php

if(isset($_GET["arama"])){

    $arama = $_GET["arama"];

    $sql = "SELECT * FROM Yazi
    WHERE Baslik LIKE '%$arama%'";

    $sorgu = mysqli_query($baglanti, $sql);





    
    while($veri = mysqli_fetch_assoc($sorgu)){

        echo $veri["Baslik"];
        echo "<br>";

        echo $veri["Icerik"];
        echo "<br>";

        echo $veri["Yayin_tarihi"];
        echo "<br><hr>";
    }

}

?>