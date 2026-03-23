<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <title>Informacije predstave</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/InformacijePredstave.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoIme"]==""){
    header("Location: ../index.php");
  }

$PredstavaID = $_POST["PredstavaID"];

$ID = "SELECT KorisnikID FROM Korisnik WHERE KorisnickoIme LIKE '" . $_SESSION["KorisnickoIme"] . "'";
$rezultatID = $mysqli->query($ID);
$redID = $rezultatID->fetch_assoc();
$KorisnikID = $redID["KorisnikID"];

$Korisnik = "SELECT * FROM Predstava WHERE PredstavaID LIKE '" . $PredstavaID . "'";
$rezultat = $mysqli->query($Korisnik);
$red = $rezultat->fetch_assoc();
$Naziv = $red["Naziv"];
$Sadrzaj = $red["Sadrzaj"];
$Glumci = $red["Glumci"];
$DatumOdrzavanja = $red["DatumOdrzavanja"];
$Zanr = $red["Zanr"];
$Cijena = $red["Cijena"];
$VrijemeOdrzavanja = $red["VrijemeOdrzavanja"];
?>

<body>
    <main class="container-fluid">
        <header class="container">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
          <a class="navbar-brand fw-bold" href="Pocetna.php">
            <i class="bi bi-house-door me-2"></i>Početna
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
              <li class="nav-item">
                <a class="nav-link" href="OnamaKorisnik.php">O nama</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="GalerijaKorisnik.php">Galerija</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  Repertoar
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="TragedijeKorisnik.php">Tragedije</a></li>
                  <li><a class="dropdown-item" href="KomedijaKorisnik.php">Komedije</a></li>
                  <li><a class="dropdown-item" href="LutkarskaKorisnik.php">Lutkarske</a></li>
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  <li><a class="dropdown-item" href="SveKorisnik.php">Sve</a></li>
                </ul>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="Rezervacije.php">Vaše rezervacije</a>
              </li>
            </ul>
            <h4 class="text-white me-3">
                <a href="Nalog.php"><?php echo $_SESSION["KorisnickoIme"]; ?></a>
            </h4>
            <button class="btn btn-outline-danger px-4"
              onclick="window.location.href='../Index.php'">Odjavi se</button>
          </div>
        </div>
      </nav>
            <h1 class="display-6 text-center mb-4">
                <?php echo $Naziv?>
            </h1>
        </header>
        <form name="Forma" action="CuvanjePodatakaPredstave.php" method="post">
            <input type="hidden" name="KorisnikID2" value="<?php echo $KorisnikID?>">
            <input type="hidden" name="PredstavaID2" value="<?php echo $PredstavaID?>">
            <input type="hidden" name="Naziv" value="<?php echo $Naziv?>">
            <input type="hidden" name="Cijena" value="<?php echo $Cijena?>">
            <input type="hidden" name="Posalji">
        </form>

        <section class="container">

            <form action="Rezervisi.php" method="post">
                <div class="card-body">
                    <div class="card mb-3 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <img class="SlikeOdabranihPredstava"  src="../images/Predstave/<?php echo $red["Naziv"]; ?>.jpg" alt="Slika nije dostupna">
                            <img class="SlikaSjedista" src="../images/Sjedista.png" alt="Slika nije dostupna" >
                        </div>
                        <?php
                            if ($red["Sadrzaj"] != "") {
                             ?>
                        <p class="card-text">Sadržaj:
                            <?php echo $Sadrzaj ?>
                        </p>
                        <?php
                            }
                            ?>
                            <?php
                            if ($red["Glumci"] != "") {
                             ?>
                        <p class="card-text">Glumci:
                            <?php echo $Glumci ?>
                        </p>
                        <?php
                            }
                            ?>
                        <p class="card-text">Žanr:
                            <?php echo $Zanr?>
                        </p>
                        <p class="card-text">Datum održavanja:
                            <?php echo $DatumOdrzavanja ?>
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <p class="card-text mb-0">Cijena:
                                <?php echo $Cijena ?> RSD
                            </p>
                            <button type="submit" name="rezervisi" class="btn btn-outline-danger">Rezerviši</button>
                        </div>
                        
                        <div class="Sjediste">
                            <p style="margin-right: 20px;">Sjedište:</p>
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
                            <select name="Sjediste">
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
                        </div>
                            <div class="d-flex justify-content-between align-items-center">
                            <p class="card-text">Vrijeme odrzavanja: <?php echo $VrijemeOdrzavanja ?> </p>
                            <button type="submit" name="kupi" class="btn btn-outline-success" onclick="Kupovina(event)">Kupi</button>
                        </div>
                        <input type="hidden" name="PredstavaID" value="<?php echo $PredstavaID?>">
                        <input type="hidden" name="KorisnikID" value="<?php echo $KorisnikID?>">
                        <input type="hidden" name="Naziv" value="<?php echo $Naziv?>">
                    </div>
                </div>
            </form>
        </section>


        <footer>
            <p class="container">Copywrite &copy; 2025 | Aleksa Kotroman | ITS student</p>
        </footer>

    </main>

    <script src="../js/bootstrap.bundle.min.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="../js/Kupi.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>