<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <title>Kupovina</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/Kupi.css" rel="stylesheet">
</head>

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoIme"]==""){
    header("Location: ../index.php");
}

$PredstavaID = $_SESSION["PredstavaID"];
$KorisnikID = $_SESSION["KorisnikID"];
$Naziv = $_SESSION["Naziv"];
$Cijena = $_SESSION["Cijena"];
$Sjediste = $_SESSION["Sjediste"];

?>

<body>
    <main>
            <?php
                 $sql = "SELECT * FROM kartice WHERE KorisnikID = $KorisnikID";
                 $rezultat = $mysqli->query($sql);
                 if ($rezultat && $rezultat->num_rows > 0) {
            ?>
            <div class="LijevaKartica">
                <h1 class="text-center mb-4">Izaberite karticu</h1>
                    <img src="../images/KarticaSlika.png" alt="Slika nije dostupna" class="SlikaKartice">
                    <?php
                        while ($red = $rezultat->fetch_assoc()) {
                    ?>
                        <div class="d-flex justify-content-between align-items-center dugmici">
                            <form method="post" name="FormaKupovinaStarom" action="PlacanjeIstomKarticom.php">
                                <button class="btn btn-outline-success button-PlatiKarticom" type="submit">**** **** **** <?php echo substr($red["BrojKartice"], -4); ?></button><br>
                                <input type="hidden" class="form-control" name="PredstavaID" value="<?php echo $PredstavaID?>">
                                <input type="hidden" class="form-control" name="KorisnikID" value="<?php echo $KorisnikID?>">
                                <input type="hidden" class="form-control" name="Sjediste" value="<?php echo $Sjediste?>">
                                <input type="hidden" class="form-control" name="Naziv" value="<?php echo $Naziv?>">
                            </form>
                            <form action="ObrisiKarticu.php" name="ObrisiKarticu" method="POST">
                                <button class="btn btn-outline-danger button-BrisiKarticu" type="button" onclick="BrisanjeKartice(event)">X</button><br>
                                <input type="hidden" name="KarticaID" value="<?php echo $red["KarticaID"]?>">
                            </form>
                        </div>
                    <?php
                        }
                    ?>
                        
            </div>
            <?php
                 }
            ?>
            <div class="DesnaKartica">
                <h1 class="text-center mb-4">Unesite podatke kartice</h1>
                <form method="post" name="FormaKupovina" action="Placanje.php">
                    <div class="mb-3">
                        <label id="Aleksa" for="BrojKartice" class="form-label">Broj kartice</label>
                        <input type="text" class="form-control" name="BrojKartice" placeholder="0000 0000 0000 0000" >
                        <p id="BrojKarticePoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="DatumVazenja" class="form-label">Datum važenja</label>
                        <input type="text" class="form-control" name="DatumVazenja" placeholder="08/26" >
                        <p id="DatumVazenjaPoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="CVC" class="form-label">CVC/CVV</label>
                        <input type="password" class="form-control" name="CVC" placeholder="358" >
                        <p id="CVCPoruka"></p>
                    </div>
                    <button type="submit" class="btn btn-outline-success" onclick="ProvjeraKupovine(event)">Izvrši plaćanje (<?php echo $Cijena?> RSD)</button><br>
                    <button id="DugmeZaOdustajanje" class="btn btn-outline-danger" type="button" onclick="window.location.href='SveKorisnik.php'">Odustani</button>
                    <input type="hidden" class="form-control" name="PredstavaID" value="<?php echo $PredstavaID?>">
                    <input type="hidden" class="form-control" name="KorisnikID" value="<?php echo $KorisnikID?>">
                    <input type="hidden" class="form-control" name="Sjediste" value="<?php echo $Sjediste?>">
                    <input type="hidden" class="form-control" name="Naziv" value="<?php echo $Naziv?>">
                    <div class="mb-3 SacuvajKarticu">
                        <input type="checkbox" name="Cuvaj" class="checkbox-Cuvanje" value="da"> Sačuvaj karticu?</input>
                    </div>
                </form>
            </div>

    </main>

    <script src="../js/bootstrap.bundle.min.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="../js/Kupi.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="../js/BrisanjeKartice.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>