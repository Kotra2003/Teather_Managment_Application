<!doctype html>
<html lang="en">

<?php
    require "konekcija.php";
    session_start();
    if($_SESSION["KorisnickoIme"]==""){
        header("Location: ../index.php");
      }
    $KorisnickoIme = $_SESSION["KorisnickoIme"];
    $sql = "SELECT * FROM `korisnik` WHERE KorisnickoIme = '$KorisnickoIme'";
    $rezultat = $mysqli->query($sql);
    if($red = $rezultat->fetch_assoc()){
        $KorisnikID = $red["KorisnikID"];
        $KorisnickoIme = $red["KorisnickoIme"];
        $Email = $red["Email"];
        $BrojTelefona = $red["BrojTelefona"];
        $Sifra = $red["Sifra"];
    }
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <title>Nalog korisnika</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/Registracija.css" rel="stylesheet">

    <link rel="stylesheet" href="icons/bootstrap-icons-1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <main>
        <section>
            <h1 class="text-center mb-4">Vaš profil</h1>
            <form method="post" name="RegistracijaForma" action="IzmjenaPodataka.php">
                <div class="form-container">
                    <div class="mb-3">
                        <label for="KorisnickoIme" class="form-label">Korisničko ime</label>
                        <input type="text" class="form-control" name="KorisnickoIme" placeholder="Mile03@_" value="<?php echo $KorisnickoIme?>">
                        <p id="KorisnickoImePoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="Email" class="form-label">Email adresa</label>
                        <input type="text" class="form-control" name="Email" placeholder="ime.prezime@gmail.com" value="<?php echo $Email?>">
                        <p id="EmailPoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="BrojTelefona" class="form-label">Broj telefona</label>
                        <input type="text" class="form-control" name="BrojTelefona" placeholder="065 000 111" value="<?php echo $BrojTelefona?>">
                        <p id="BrojTelefonaPoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="Sifra" class="form-label">Šifra</label>
                        <input type="password" class="form-control" name="Sifra" placeholder="ds3bn21*e?@" value="<?php echo $Sifra?>">
                        <p id="SifraPoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="SifraPotvrda" class="form-label">Šifra Potvrda</label>
                        <input type="password" class="form-control" name="SifraPotvrda" placeholder="ds3bn21*e?@" value="<?php echo $Sifra?>">
                        <p id="SifraPotvrdaPoruka"></p>
                    </div>
                </div>

                <!-- Dugmad -->
                <div class="form-buttons">
                    <button name="Registruj" class="btn btn-outline-primary" type="button" onclick="ProvjeraRegistracije(event)">Potrvdi izmjenu</button>
                    <button type="button" class="btn btn-outline-danger" onclick="window.location.href='Pocetna.php'">Odustani</button>
                </div>

                <input type="hidden" class="form-control" name="KorisnikID" value="<?php echo $KorisnikID?>">
            </form>
        </section>
    </main>

    <script src="../js/bootstrap.bundle.min.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="../js/RegistracijaLogovanje.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
        
</body>

</html>