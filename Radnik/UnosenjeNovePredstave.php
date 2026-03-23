<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Poruke.css">
    <title>Unos nove predstave</title>
</head>
<body>
    <?php
    require "konekcija.php";

    $Naziv = $_POST["Naziv"];
    $Datum = $_POST["Datum"];
    $Vrijeme = $_POST["Vrijeme"];
    $Zanr = $_POST["Zanr"];
    $Sala = $_POST["Sala"];
    $Cijena = $_POST["Cijena"];
    $Sadrzaj = $_POST["Sadrzaj"];
    $Glumci = $_POST["Glumci"];


    $provjeraSql = "SELECT * FROM predstava WHERE DatumOdrzavanja = '$Datum' AND VrijemeOdrzavanja = '$Vrijeme' AND Sala = '$Sala'";
    $rezultat = $mysqli->query($provjeraSql);
    
    if ($rezultat->num_rows > 0) {
    ?>
        <div class="NeuspjehPoruka">
            <h1>
                Greška! Odabrana sala je već zauzeta u to vrijeme!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "UpravljajPredstavama.php";
            }

            document.body.addEventListener("click", povratak);
            setTimeout(function(){
                window.location.href = "UpravljajPredstavama.php";
            }, 3000);
        </script>
     <?php
    } else if($Naziv != "" && $Datum != "" && $Vrijeme != "" && $Zanr != "" && $Sala != "" && $Cijena != ""){

    $sql = "INSERT INTO `predstava` (`PredstavaID`, `Naziv`, `DatumOdrzavanja`, `Zanr`, `Sadrzaj`, `VrijemeOdrzavanja`, `Sala`, `Cijena`, `Glumci`) 
                 VALUES (NULL, '$Naziv', '" . $Datum . "', '" . $Zanr . "', '$Sadrzaj', '" . $Vrijeme . "', '" . $Sala . 
                 "', '" . $Cijena . "','" . $Glumci ."')";

    if ($mysqli->query($sql)) {
        ?>

        <div class="UspjehPoruka">
            <h1>
                Predstava je uspješno unesena u sistem!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "UpravljajPredstavama.php";
            }

            document.body.addEventListener("click", povratak);
            setTimeout(function(){
                window.location.href = "UpravljajPredstavama.php";
            }, 3000);
        </script>

        <?php
         } else {
             echo "<script>alert('Došlo je do greške prilikom unosa predstave. Pokušajte ponovo.');</script>";
         }
     }
     else{
        ?>
        <div class="NeuspjehPoruka">
            <h1>
                Greška svi podaci su obavezni!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "UpravljajPredstavama.php";
            }

            document.body.addEventListener("click", povratak);
            setTimeout(function(){
                window.location.href = "UpravljajPredstavama.php";
            }, 3000);
        </script>
     <?php
     }
    ?>
</body>
</html>


