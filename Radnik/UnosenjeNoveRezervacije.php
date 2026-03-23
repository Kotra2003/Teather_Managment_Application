<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Poruke.css">
    <title>Unos nove rezervacije</title>
</head>
<body>
    <?php
    require "konekcija.php";

    $PredstavaID = $_POST["PredstavaID"];
    $Sjediste = $_POST["Sjediste"];
    $NaIme = $_POST["NaIme"];
    $Naziv = $_POST["Naziv"];



    if($PredstavaID != 0 && $Sjediste != "" && $NaIme != ""){

        $Unos = "INSERT INTO rezervacija (`RezervacijaID`, `PredstavaID`, `NaIme`, `Sjediste`) 
         VALUES (NULL, '" . $PredstavaID . "', '" . $NaIme . "','" . $Sjediste . "')";
         $mysqli->query($Unos);

        ?>

        <div class="UspjehPoruka">
            <h1>
                Uspješno ste rezervisali kartu!<br>
                Naziv predstave: "<?php echo $Naziv?>" <br>
                Sjedište: <?php echo $Sjediste?>
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "PregledRezervacija.php";
            }

            document.body.addEventListener("click", povratak);
            setTimeout(function(){
                window.location.href = "PregledRezervacija.php";
            }, 3000);
        </script>

        <?php
    }
    else{
        ?>
        <div class="NeuspjehPoruka">
            <h1>
                Greška! Svi podaci su obavezni!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "PregledRezervacija.php";
            }

            document.body.addEventListener("click", povratak);
            setTimeout(function(){
                window.location.href = "PregledRezervacija.php";
            }, 3000);
        </script>
        <?php
    }
    ?>
</body>
</html>


