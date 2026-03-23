<?php
    $Ime = "root";
    $Sifra = "";
    $db = "pozoriste";
    $mysqli =  new mysqli("localhost",$Ime,$Sifra,$db);

    if($mysqli->error){
        die("Greska! " . $mysqli->error);
    }
?>