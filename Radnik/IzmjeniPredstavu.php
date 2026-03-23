<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Poruke.css">
    <title>Izmjena Predstave</title>
</head>
<body>
    <?php
    require "konekcija.php";
    
    $PredstavaID = $_POST["PredstavaID"];
    $Naziv = $_POST["Naziv"];
    $DatumOdrzavanja = $_POST["Datum"];
    $VrijemeOdrzavanja = $_POST["Vrijeme"];
    $Zanr = $_POST["Zanr"];
    $Sala = $_POST["Sala"];
    $Cijena = $_POST["Cijena"];
    $Sadrzaj = $_POST["Sadrzaj"];
    $Glumci = $_POST["Glumci"];

    if ($PredstavaID == "" || $Naziv == "" || $DatumOdrzavanja == "" || $VrijemeOdrzavanja == "" || $Zanr == "" || $Sala == "" || $Cijena == "") {
        ?>
            <div class="NeuspjehPoruka">
                <h1>
                    Greška! Svi podaci su obavezni!
                </h1>
            </div>
            <script>
                function povratak() {
                    window.location.href = "IzmjenaPredstava.php";
                }

                document.body.addEventListener("click", povratak);

                setTimeout(function(){
                    window.location.href = "IzmjenaPredstava.php";
                }, 3000);
            </script>
         <?php
        } else {
            
            $sql = "UPDATE predstava SET Naziv = '" . $Naziv . "', DatumOdrzavanja = '" . $DatumOdrzavanja . "', VrijemeOdrzavanja = '" .
             $VrijemeOdrzavanja ."', Zanr = '" . $Zanr . 
             "', Sala = '" . $Sala . "', Cijena = '" . $Cijena . "', Sadrzaj = '" . $Sadrzaj . "', Glumci = '" . $Glumci .
             "' WHERE PredstavaID = '" . $PredstavaID . "'";
            
            if ($mysqli->query($sql)) {
            ?>
                <div class="UspjehPoruka">
                    <h1>
                        Podaci predstave su uspješno izmijenjeni!
                    </h1>
                </div>
                <script>
                function povratak() {
                    window.location.href = "IzmjenaPredstava.php";
                }

                document.body.addEventListener("click", povratak);

                setTimeout(function(){
                    window.location.href = "IzmjenaPredstava.php";
                }, 3000);
                </script>
            <?php
            } else {
                echo "<script>alert('Došlo je do greške prilikom izmjene. Pokušajte ponovo.');</script>";
            }
        }
    ?>
</body>
</html>
