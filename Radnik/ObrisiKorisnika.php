<?php
    require "konekcija.php";

    $KorisnikID = $_POST["KorisnikID"];
    $Ime = $_POST["Ime"];

    $Brisi = "DELETE FROM `kartice` WHERE KorisnikID = $KorisnikID";
    $mysqli->query($Brisi);

    $Brisi = "DELETE FROM `rezervacija` WHERE KorisnikID = $KorisnikID";
    $mysqli->query($Brisi);

    $Brisi = "DELETE FROM `korisnik` WHERE KorisnikID = $KorisnikID";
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
    <title>Brisanje korisnikas</title>
</head>

<body>
    <div class="UspjehPoruka">
        <h1>
            Korisnik <?php echo $Ime?> je uspješno obrisan!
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