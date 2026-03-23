<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/IzmjenaPredstava.css" rel="stylesheet">

    <script src="../js/IzmjenaPredstave.js"></script>
    <script src="../js/PredstavaProvjera.js"></script>
    <title>Izmena Predstave</title>
</head>

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoImeR"]==""){
    header("Location: ../index.php");
  }

$PredstavaID = "";
$Naziv = "";
$VrijemeOdrzavanja = "";
$DatumOdrzavanja = "";
$Cijena = "";
$Sadrzaj = "";
$Zanr = "";
$Sala = "";
$Glumci = "";

if(isset($_POST["Posalji"])){
    $IzabranaPredstava = $_POST["Posalji"]; 

    $sql = "SELECT * FROM predstava WHERE PredstavaID = '$IzabranaPredstava'";
    $rezultat = $mysqli->query($sql);
    
    
    if ($red = $rezultat->fetch_assoc()) {
        $PredstavaID = $red["PredstavaID"];
        $Naziv = $red["Naziv"];
        $VrijemeOdrzavanja = $red["VrijemeOdrzavanja"];
        $DatumOdrzavanja = $red["DatumOdrzavanja"];
        $Cijena = $red["Cijena"];
        $Sadrzaj = $red["Sadrzaj"];
        $Zanr = $red["Zanr"];
        $Sala = $red["Sala"];
        $Glumci = $red["Glumci"];
    }
}
?>

<body>
    <div>
    <h4 class="NaslovKartice">Predstave</h4>
        <div class="Informacije d-flex justify-content-between align-items-center"> 
            <h4><?php echo $_SESSION["KorisnickoImeR"]; ?></h4>
            <button class="btn btn-outline-danger dugme" onclick="window.location.href='../Index.php'">Odjavi se</button>
            <button class="btn btn-outline-primary dugme" onclick="window.location.href='../Radnik/Pocetna.php'">Meni</button>
        </div>

        <div class="card">
            <div class="card-body">
                <ul class="nav nav-tabs">
                    <li class="nav-item"><a class="nav-link" href="UpravljajPredstavama.php">Unos nove</a></li>
                    <li class="nav-item"><a class="nav-link" href="BrisanjePredstava.php">Brisanje</a></li>
                    <?php
                        if($_SESSION["Admin"] == 1){
                            ?> <li class="nav-item"><a class="nav-link active" href="IzmjenaPredstava.php">Izmjena</a></li> <?php
                        }
                    ?>
                    <li class="nav-item"><a class="nav-link" href="UnosSlikePredstave.php">Slika</a></li>
                </ul>

                
                <form name="Forma" method="post" action="IzmjenaPredstava.php">
                    <input type="hidden" name="Posalji">
                </form>

                <form name="Unesi" class="InformacijeZaUnos" action="IzmjeniPredstavu.php" method="post">
                    <div>
                        <label for="Naziv">Naziv:</label>
                        <input type="text" id="Naziv" name="Naziv" placeholder="Unesite naziv predstave" value="<?php echo $Naziv; ?>">
                        <label id="NazivPoruka"></label>
                    </div>

                    <div>
                        <label for="Datum">Datum održavanja:</label>
                        <input type="date" id="Datum" name="Datum" value="<?php echo $DatumOdrzavanja; ?>">
                        <label id="DatumPoruka"></label>
                    </div>

                    <div>
                        <label for="Vrijeme">Vrijeme održavanja:</label>
                        <input type="time" id="Vrijeme" name="Vrijeme" value="<?php echo $VrijemeOdrzavanja; ?>">
                        <label id="VrijemePoruka"></label>
                    </div>

                    <div>
                        <label for="Zanr">Žanr:</label>
                        <select name="Zanr" style="margin-left: 10px;">
                            <option value="Komedija" <?php echo ($Zanr == "Komedija") ? "selected" : ""; ?>>Komedija</option>
                            <option value="Tragedija" <?php echo ($Zanr == "Tragedija") ? "selected" : ""; ?>>Tragedija</option>
                            <option value="Lutkarska" <?php echo ($Zanr == "Lutkarska") ? "selected" : ""; ?>>Lutkarska</option>
                        </select>
                    </div>

                    <div style="margin-top: 10px;">
                        <label for="Sala">Sala:</label>
                        <select id="Sala" name="Sala" style="margin-left: 10px;">
                            <option value="S1" <?php echo ($Sala == "S1") ? "selected" : ""; ?>>Sala 1</option>
                            <option value="S2" <?php echo ($Sala == "S2") ? "selected" : ""; ?>>Sala 2</option>
                            <option value="S3" <?php echo ($Sala == "S3") ? "selected" : ""; ?>>Sala 3</option>
                        </select>
                    </div>

                    <div>
                        <label for="Cijena">Cijena:</label>
                        <input type="text" id="Cijena" name="Cijena" placeholder="Unesite cijenu" value="<?php echo $Cijena; ?>">
                        <label id="CijenaPoruka"></label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <label for="Sadrzaj">Sadržaj:</label>
                        <select name="IzabranaPredstava" style="width: 350px;" onchange="BiranjePredstave(event)">
                        <option value="1" disabled selected style="display:none">Predstava</option>
                            <?php 
                            $sql = "SELECT * FROM predstava";
                            if ($rezultat = $mysqli->query($sql)) {
                                while ($red = $rezultat->fetch_assoc()) {
                                    echo "<option value='{$red["PredstavaID"]}'>{$red["Naziv"]} - {$red["DatumOdrzavanja"]} - {$red["VrijemeOdrzavanja"]}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <textarea name="Sadrzaj" id="Sadrzaj" placeholder="Unesite sadržaj predstave"><?php echo $Sadrzaj; ?></textarea>
                    <label for="Glumci">Glumci:</label>
                    <textarea name="Glumci" id="Glumci" class="glumci"  placeholder="Unesite glumce"><?php echo $Glumci; ?></textarea>
                    <input type="hidden" name="PredstavaID" value="<?php echo $PredstavaID; ?>">
                    <button type="submit" id="UnosPredstave" class="btn btn-outline-primary" onclick="ProvjeraPredstave(event) ">Potvrdi izmjenu predstave</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
