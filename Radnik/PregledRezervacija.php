<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/PregledRezervacija.css" rel="stylesheet">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <title>Rezervacije</title>
</head>

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoImeR"]==""){
    header("Location: ../index.php");
  }


$PredstavaID = 0;
$Naziv = "";
$VrijemeOdrzavanja = "";
$DatumOdrzavanja = "";

if(isset($_POST["Posalji"])){
    $PredstavaID = $_POST["Posalji"]; 

    $sql = "SELECT * FROM `predstava` WHERE PredstavaID = '$PredstavaID'";
    $rezultat = $mysqli->query($sql);
    
    if ($red = $rezultat->fetch_assoc()) {
        $Naziv = $red["Naziv"];
        $VrijemeOdrzavanja = $red["VrijemeOdrzavanja"];
        $DatumOdrzavanja = $red["DatumOdrzavanja"];
    }

    
}
?>

<body>
    <div>
       <h4 class="NaslovKartice">Rezervacije</h4>
        <div class="Informacije d-flex justify-content-between align-items-center">
            <h4>
                <?php echo $_SESSION["KorisnickoImeR"]; ?>
            </h4>
            <button class="btn btn-outline-danger dugme"
                onclick="window.location.href='../Index.php'">Odjavi se</button>
            <button class="btn btn-outline-primary dugme"
                onclick="window.location.href='../Radnik/Pocetna.php'">Meni</button>
        </div>
        <div class="card">
            <div class="card-body">
            <ul class="nav nav-tabs" style="margin-bottom: 20px;">
                    <li class="nav-item">
                        <a class="nav-link active" href="PregledRezervacija.php">Unos novih</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="BrisanjeRezervacija.php">Brisanje</a>
                    </li>
                </ul>

                <form name="Forma" method="post" action="PregledRezervacija.php">
                    <input type="hidden" name="Posalji">
                </form>

                <form action="UnosenjeNoveRezervacije.php" name="Unos" method="POST">
                <p for="IzabranaPredstava" class="Unos">Izaberite predstavu:</p>
                <select name="IzabranaPredstava" class="Select-RucniOdabir" onchange="BiranjePredstave(event)">
                <option value="1" disabled selected style="display:none">Predstava</option>
              <?php 
                $sql = "SELECT * FROM `predstava`";
                if ($rezultat = $mysqli->query($sql)) {
                    while ($red = $rezultat->fetch_assoc()) {
                ?>
                    <option value="<?php echo $red["PredstavaID"]?>"><?php echo $red["Naziv"]?> - <?php echo $red["DatumOdrzavanja"]?> - <?php echo $red["VrijemeOdrzavanja"]?></option>
                <?php
                    }
                }
                ?>
              </select>

              <p class="Unos">Naziv: <?php echo $Naziv?></p>
              <p class="Unos">Datum odrzavanja: <?php echo $DatumOdrzavanja?></p>
              <p class="Unos">Vrijeme odrzavanja: <?php echo $VrijemeOdrzavanja?></p>
              <input type="hidden" name="PredstavaID" value="<?php echo $PredstavaID?>"></input>
              <input type="hidden" name="Naziv" value="<?php echo $Naziv?>"></input>
              <p for="Sjediste" class="Unos">Izaberite sjediste:</p>
              <?php
                                $zauzeta_sjedista = [];
                                $sql = "SELECT Sjediste FROM rezervacija WHERE PredstavaID = $PredstavaID";
                                $rezultat = $mysqli->query($sql);

                                if ($rezultat->num_rows > 0) {
                                    while ($row = $rezultat->fetch_assoc()) {
                                        $zauzeta_sjedista[] = $row['Sjediste'];
                                    }
                                }
                            ?>
                            <select name="Sjediste" class="Select-RucniOdabir">
                                <?php
                                    $redovi = range('A', 'C');
                                    $kolone = range(1, 12);
        
                                foreach ($redovi as $red) {
                                    foreach ($kolone as $kolona) {
                                        $sjediste = $red . $kolona;
                                        if (in_array($sjediste, $zauzeta_sjedista) || $sjediste == "A1") {
                                            continue;
                                        }
                                        echo "<option value='$sjediste'>$sjediste</option>";
                                    }
                                }
                                ?>
                            </select>

              <p for="NaIme" class="Unos">Na ime:</p>
              <input type="text" name="NaIme"><br>

              <button id="Button-RucniUnosRezervacije" type="submit" class="btn btn-outline-primary" onclick="ProvjeraRezervacije(event)">Unesi rezervaciju</button>
                </form>

                <script src="../js/BiranjePredstave.js"></script>
            </div>
        </div>
    </div>
</body>

</html>