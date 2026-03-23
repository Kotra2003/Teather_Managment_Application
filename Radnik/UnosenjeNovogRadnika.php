<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Poruke.css">
    <title>Unos novg radnika</title>
</head>
<body>
    <?php
    require "konekcija.php";
    
    $KorisnickoIme = $_POST["KorisnickoIme"];
    $Email = $_POST["Email"];
    $BrojTelefona = $_POST["BrojTelefona"];
    $Sifra = $_POST["Sifra"];
    $Aktivan = true;

    $provjeraSql = "SELECT * FROM radnik WHERE KorisnickoIme = '$KorisnickoIme' OR Email = '$Email'";
    $rezultat = $mysqli->query($provjeraSql);
    
    if ($rezultat->num_rows > 0) {
    ?>
        <div class="NeuspjehPoruka">
            <h1>
                Greška! Korisničko ime ili email je već zauzeto!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "UpravljajRadnicima.php";
            }

            document.body.addEventListener("click", povratak);

            setTimeout(function(){
                window.location.href = "UpravljajRadnicima.php";
            }, 3000);
        </script>
    <?php
    } else if($KorisnickoIme != "" && $Email != "" && $BrojTelefona != "" && $Sifra != ""){
        
        $sql = "INSERT INTO `radnik` (`RadnikID`, `KorisnickoIme`, `Email`, `Sifra`, `BrojTelefona`, `Aktivan`) 
                VALUES (NULL, '$KorisnickoIme', '$Email', '$Sifra', '$BrojTelefona','$Aktivan');";
        
        if ($mysqli->query($sql)) {
            ?>
        <div class="UspjehPoruka">
            <h1>
                Uspješno ste kreirali novi nalog za radnika!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "UpravljajRadnicima.php";
            }

            document.body.addEventListener("click", povratak);

            setTimeout(function(){
                window.location.href = "UpravljajRadnicima.php";
            }, 3000);
        </script>
    <?php
        } else {
            echo "<script>alert('Došlo je do greške prilikom registracije. Pokušajte ponovo.');</script>";
        }
    }
    ?>
</body>
</html>


