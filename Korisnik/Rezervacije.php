<!doctype html>
<html lang="en">

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoIme"]==""){
  header("Location: ../index.php");
}
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <title>Rezervacija</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/Predstave.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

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
            <h1 class="display-6 ">Vaše rezervacije</h1>
        </header>


        <section class="container">
            <div class="row row-cols-1 row-cols-md-4 g-3">
                <?php 
                    $sql = "SELECT * FROM `rezervacija` AS r JOIN `korisnik` AS k ON r.KorisnikID  = k.KorisnikID
                     JOIN `predstava` AS p ON p.PredstavaID = r.PredstavaID WHERE k.KorisnickoIme = '" . $_SESSION["KorisnickoIme"] . "'";
                     $rezultat = $mysqli->query($sql);
                    if ($rezultat->num_rows > 0) {
                        while ($red = $rezultat->fetch_assoc()) {
                  ?>
                            <form action="Otkazi.php" method="post">
                                <div class="col">
                                    <div class="card">
                                        <img src="../images/Predstave/<?php echo $red["Naziv"]?>.jpg" class="slika-rezervacije" alt="Slika
                                            nije dostupna">
                                        <div class="card-body">
                                        <h5 class="card-title">
                                        <?php echo $red["Naziv"]?>
                                        </h5>
    
                                        <p class="card-text">Datum održavanja: <?php echo $red["DatumOdrzavanja"]?></p>
                                        <p class="card-text">Vrijeme održavanja: <?php echo $red["VrijemeOdrzavanja"]?></p>
                                        <p class="card-text">Sjedište: <?php echo $red["Sjediste"]?></p>
                                        <p class="card-text">Sala: <?php echo $red["Sala"]?></p>

                                        <?php if($red["Kupljena"]==1){ ?>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <p class="kupljena-tekst">Kupljena</p>
                                                <button type="submit" name="Otkazi" class="btn btn-outline-danger">Otkaži</button>
                                            </div>
                                        <?php }else{ ?>

                                            <div class="d-flex justify-content-between align-items-center">
                                                <p class="card-text">Cijena: <?php echo $red["Cijena"]?> RSD</p>
                                                <button type="submit" name="Otkazi" class="btn btn-outline-danger">Otkaži</button>
                                            </div>

                                        <?php } ?>

                                        <input type="hidden" name="RezervacijaID" value="<?php echo $red["RezervacijaID"]?>">
                                        <input type="hidden" name="Naziv" value="<?php echo $red["Naziv"]?>">
                                </div>
                            </form>
                         </div>
                    </div>
                <?php
                        }
                    }
                    else{
                        ?>
                            <div class="NemaRezlutata">
                                <h1>Trenutno nemate rezervacija</h1>
                            </div>
                        <?php
                    }
                ?>
            </div>
        </section>

        <footer>
            <p class="container">Copywrite &copy; 2025 | Aleksa Kotroman | ITS student</p>
        </footer>

    </main>
    <script src="../js/bootstrap.bundle.min.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous">
    </script>
    <script src="../js/Kupi.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous">
    </script>
</body>

</html>