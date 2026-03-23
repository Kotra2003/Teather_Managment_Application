<?php
    require "konekcija.php";

    $RezervacijaID = $_POST["RezervacijaID"];
    $Naziv = $_POST["Naziv"];

    $Brisi = "DELETE FROM `rezervacija` WHERE RezervacijaID = $RezervacijaID";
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
    
    <title>Otkazivanje</title>
</head>

<body>
    <div class="UspjehPoruka">
        <h1>
            Uspješno ste otkazali rezervaciju!<br>
            Naziv predstave: "<?php echo $Naziv?>" <br>
        </h1>
    </div>
</body>
<script>
    function povratak() {
        window.location.href = "Rezervacije.php";
    }

    document.body.addEventListener("click", povratak);

    setTimeout(function () {
        window.location.href = "Rezervacije.php";
    }, 2500);
</script>

</html>