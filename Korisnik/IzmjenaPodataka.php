<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Poruke.css">
    <title>Izmjena podataka</title>
</head>
<body>
    <?php
    require "konekcija.php";
    session_start();
    if($_SESSION["KorisnickoIme"]==""){
        header("Location: ../index.php");
      }
    $KorisnikID = $_POST["KorisnikID"];
    $KorisnickoIme = $_POST["KorisnickoIme"];
    $Email = $_POST["Email"];
    $BrojTelefona = $_POST["BrojTelefona"];
    $Sifra = $_POST["Sifra"];

    $provjeraSql = "SELECT * FROM korisnik WHERE (KorisnickoIme = '$KorisnickoIme' OR Email = '$Email') AND KorisnikID != $KorisnikID";
    $rezultat = $mysqli->query($provjeraSql);
    
    if ($rezultat->num_rows > 0) {
    ?>
        <div class="NeuspjehPoruka">
            <h1>
                Greška! Korisničko ime ili email adresa je već zauzeto!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "Nalog.php";
            }

            document.body.addEventListener("click", povratak);
            setTimeout(function(){
                window.location.href = "Nalog.php";
            }, 3000);
        </script>
    <?php
    }else if ($KorisnikID == "" || $KorisnickoIme == "" || $Email == "" || $BrojTelefona == "" || $Sifra == "") {
        ?>
            <div class="NeuspjehPoruka">
                <h1>
                    Greška! Svi podaci su obavezni!
                </h1>
            </div>
            <script>
                function povratak() {
                window.location.href = "Nalog.php";
                }

                document.body.addEventListener("click", povratak);
                setTimeout(function(){
                    window.location.href = "Nalog.php";
                }, 3000);
            </script>
         <?php
        } else {
            
            $sql = "UPDATE korisnik SET KorisnickoIme = '" . $KorisnickoIme . "', Email = '" . $Email . "', BrojTelefona = '" . $BrojTelefona ."', Sifra = '" . $Sifra . 
             "' WHERE KorisnikID = '" . $KorisnikID . "'";
            $_SESSION["KorisnickoIme"] = $KorisnickoIme;
            if ($mysqli->query($sql)) {
            ?>
                <div class="UspjehPoruka">
                    <h1>
                        Vaši podaci su uspješno izmijenjeni!
                    </h1>
                </div>
                <script>
                    function povratak() {
                        window.location.href = "Nalog.php";
                    }

                    document.body.addEventListener("click", povratak);
                    
                    setTimeout(function(){
                        window.location.href = "Nalog.php";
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


