<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="css/Poruke.css">
    <title>Provjera podataka</title>
</head>
<body>
    <?php
    require "konekcija.php";
    
    $korisnickoIme = $_POST["KorisnickoIme"];
    $Email = $_POST["Email"];
    $provjeraSql = "SELECT * FROM korisnik WHERE KorisnickoIme = '$korisnickoIme' OR Email = '$Email'";
    $rezultat = $mysqli->query($provjeraSql);
    $Aktivan = true;
    
    if ($rezultat->num_rows > 0) {
    ?>
        <div class="NeuspjehPoruka">
            <h1>
                Registracija nije moguća! Korisničko ime ili email je zauzeto!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "Registracija.php";
            }

            document.body.addEventListener("click", povratak);
            setTimeout(function(){
                window.location.href = "Registracija.php";
            }, 3000);
        </script>
    <?php
    } else if($korisnickoIme != "" && $_POST["Email"] != "" && $_POST["Sifra"] != "" && $_POST["BrojTelefona"] != ""){
        
        $sql = "INSERT INTO `korisnik` (`KorisnikID`, `KorisnickoIme`, `Email`, `Sifra`, `BrojTelefona`,`Aktivan`) 
                VALUES (NULL, '$korisnickoIme', '" . $_POST["Email"] . "', '" . $_POST["Sifra"] . "', '" . $_POST["BrojTelefona"] . "', '$Aktivan');";
        
        if ($mysqli->query($sql)) {
        ?>
        <div class="UspjehPoruka">
            <h1>
                Uspješno ste registrovali nalog!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "Logovanje.php";
            }

            document.body.addEventListener("click", povratak);
            setTimeout(function(){
                window.location.href = "Logovanje.php";
            }, 3000);
        </script>
        <?php
        } else {
            echo "<script>alert('Došlo je do greške prilikom registracije. Pokušajte ponovo.');</script>";
        }
    }
    else{

    }
    ?>
</body>
</html>


