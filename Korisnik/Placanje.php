<?php
    require "konekcija.php";

    $PredstavaID = $_POST["PredstavaID"];
    $KorisnikID = $_POST["KorisnikID"];
    $Sjediste = $_POST["Sjediste"];
    $Naziv = $_POST["Naziv"];

    if (isset($_POST["Cuvaj"]) && $_POST["Cuvaj"] === 'da') {
        $Cuvaj = true;
    } else {
        $Cuvaj = false;
    }
    
    $Unos = "INSERT INTO rezervacija (`RezervacijaID`, `PredstavaID`, `KorisnikID`, `Sjediste`, `Kupljena`) 
    VALUES (NULL, '" . $PredstavaID . "', '" . $KorisnikID . "','" . $Sjediste . "','" . true . "')";
    $mysqli->query($Unos);

    $BrojKartice = $_POST["BrojKartice"];
    $DatumVazenja = $_POST["DatumVazenja"];
    $CVC = $_POST["CVC"];

    $sql = "SELECT * FROM `kartice` WHERE BrojKartice = '$BrojKartice' AND KorisnikID = '$KorisnikID'";
    $rezultat = $mysqli->query($sql);
    if ($rezultat && $rezultat->num_rows <= 0 && $Cuvaj == true) {
        $Unos2 = "INSERT INTO kartice (`KarticaID`, `KorisnikID`, `BrojKartice`, `DatumVazenja`, `CVC`) 
        VALUES (NULL, '" . $KorisnikID . "', '" . $BrojKartice . "','" . $DatumVazenja . "','" . $CVC . "')";
        $mysqli->query($Unos2);
    }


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
    <title>Rezervacija</title>
    </head>
    <body>
        <div class="UspjehPoruka">
            <h1>
                Uspješno ste kupili kartu!<br>
                Naziv predstave: "<?php echo $Naziv?>" <br>
                Sjedište: <?php echo $Sjediste?>
            </h1>
        </div>
    </body>
    <script>
        function povratak() {
            window.location.href = "SveKorisnik.php";
        }

        document.body.addEventListener("click", povratak);

        setTimeout(function(){
            window.location.href = "SveKorisnik.php";
        }, 3000);
    </script>
    </html>   
    <?php
?>

