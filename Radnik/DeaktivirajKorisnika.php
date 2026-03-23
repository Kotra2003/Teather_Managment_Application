<?php
    require "konekcija.php";
    

    $KorisnikID = $_POST["KorisnikID"];
    $Ime = $_POST["Ime"];

    $Brisi = "UPDATE `korisnik` SET Aktivan = 0 WHERE KorisnikID = $KorisnikID";
    $mysqli->query($Brisi);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Poruke.css">
    <title>Deaktivacija</title>
</head>

<body>
    <div class="UspjehPoruka">
        <h1>
            Nalog korisnika <?php echo $Ime?> je uspješno deaktiviran!
        </h1>
    </div>
</body>
<script>
    function povratak() {
        window.location.href = "UpravljajKorisnicima.php";
    }

    document.body.addEventListener("click", povratak);
    
    setTimeout(function () {
        window.location.href = "UpravljajKorisnicima.php";
    }, 3000);
</script>

</html>