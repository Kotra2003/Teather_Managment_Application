<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/UpravljajPredstavama.css" rel="stylesheet">

    <script src="../js/PredstavaProvjera.js"></script>
    <title>Predstave</title>
</head>

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoImeR"]==""){
    header("Location: ../index.php");
  }
?>

<body>
    <div >
    <h4 class="NaslovKartice">Predstave</h4>
    <div class="Informacije d-flex justify-content-between align-items-center"> 
      <h4><?php echo $_SESSION["KorisnickoImeR"]?></h4>
      <button class="btn btn-outline-danger dugme" onclick="window.location.href='../Index.php'">Odjavi se</button>
      <button class="btn btn-outline-primary dugme" onclick="window.location.href='../Radnik/Pocetna.php'">Meni</button>
    </div>

    <div class="card" >
        <div class="card-body">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                  <a class="nav-link active" href="UpravljajPredstavama.php">Unos nove</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="BrisanjePredstava.php">Brisanje</a>
                </li>
                <?php
                        if($_SESSION["Admin"] == 1){
                            ?> <li class="nav-item"><a class="nav-link" href="IzmjenaPredstava.php">Izmjena</a></li> <?php
                        }
                    ?>
                <li class="nav-item">
                  <a class="nav-link" href="UnosSlikePredstave.php">Slika</a>
                </li>
              </ul>
              <form name="Unesi" class="InformacijeZaUnos" action="UnosenjeNovePredstave.php" method="post">
                <div>
                    <label for="Naziv">Naziv:</label>
                    <input type="text" id="Naziv" name="Naziv" placeholder="Unesite naziv predstave">
                    <label id="NazivPoruka"></label>
                </div>

                <div>
                    <label for="Datum">Datum održavanja:</label>
                    <input type="date" id="Datum" name="Datum">
                    <label id="DatumPoruka"></label>
                </div>
                
                <div>
                    <label for="Vrijeme">Vrijeme održavanja:</label>
                    <input type="time" id="Vrijeme" name="Vrijeme">
                    <label id="VrijemePoruka"></label>
                </div>

                <div>
                    <label for="Zanr">Žanr:</label>
                    <select name="Zanr" style="margin-left: 10px;">
                        <option value="Komedija">Komedija</option>
                        <option value="Tragedija">Tragedija</option>
                        <option value="Lutkarska">Lutkarska</option>
                    </select>
                    <label id="ZanrPoruka"></label>
                </div>

                
                <div style="margin-top: 10px;">
                    <label for="Sala">Sala:</label>
                    <select id="Sala" name="Sala" style="margin-left: 10px;">
                        <option value="S1">Sala 1</option>
                        <option value="S2">Sala 2</option>
                        <option value="S3">Sala 3</option>
                    </select>
                    <label id="SalaPoruka"></label>
                </div>

                <div>
                    <label for="Cijena">Cijena:</label>
                    <input type="text" id="Cijena" name="Cijena" placeholder="Unesite cijenu">
                    <label id="CijenaPoruka"></label>
                </div>

                <label for="Sadrzaj">Sadržaj:</label>
                <textarea name="Sadrzaj" id="Sadrzaj" placeholder="Unesite sadržaj predstave"></textarea>
                <label for="Glumci">Glumci:</label>
                <textarea name="Glumci" id="Glumci" class="glumci"  placeholder="Unesite glumce"></textarea>

                <button type="submit" id="UnosPredstave" class="btn btn-outline-primary" onclick="ProvjeraPredstave(event)">Unesi novu predstavu</button>
              </form>
        </div>
    </div>
    </div>
</body>
</html>