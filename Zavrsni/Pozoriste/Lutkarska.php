<?php
require "konekcija.php";
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
  <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
  <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
  <title>Lutkarske</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/Predstave.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/NemaRezultata.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
  <main class="container-fluid">
    <header class="container">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
          <a class="navbar-brand fw-bold" href="Index.php">
            <i class="bi bi-house-door me-2"></i>Početna
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
              <li class="nav-item">
                <a class="nav-link" href="ONama.html">O nama</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="Galerija.html">Galerija</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Repertoar
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="Tragedije.php">Tragedije</a></li>
                  <li><a class="dropdown-item" href="Komedija.php">Komedije</a></li>
                  <li><a class="dropdown-item" href="Lutkarska.php">Lutkarske</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="Sve.php">Sve</a></li>
                </ul>
              </li>
            </ul>
            <button class="btn btn-outline-primary px-4" onclick="window.location.href='Logovanje.php'">Prijavi se</button>
          </div>
        </div>
      </nav>
      <h1 class="display-6 ">Lutkarske</h1>
    </header>


    <section class="container">
      <?php
      $sql = "SELECT * FROM predstava WHERE Zanr = 'Lutkarska'";
      $rezultat = $mysqli->query($sql);
      if ($rezultat->num_rows > 0) {
        while ($red = $rezultat->fetch_assoc()) {
          ?>
          <div class="card mb-3">
            <img src="images/Predstave/<?php echo $red["Naziv"] ?>.jpg" class="slika-predstave" alt="Slika predstave nije dostupna">
            <div class="card-body">
              <h5 class="card-title"><?php echo $red["Naziv"] ?></h5>
              <?php
              if ($red["Sadrzaj"] != "") {
                ?>
                <p class="card-text">Sadržaj: <?php echo $red["Sadrzaj"] ?></p>
                <?php
              }
              ?>
              <p class="card-text">Žanr: <?php echo $red["Zanr"] ?></p>
              <p class="card-text">Datum održavanja: <?php echo $red["DatumOdrzavanja"] ?></p>
              <p class="card-text">Vrijeme održavanja: <?php echo $red["VrijemeOdrzavanja"] ?></p>
              <div class="d-flex justify-content-between align-items-center">
                  <p class="card-text mb-0">Cijena: <?php echo $red["Cijena"] ?> RSD</p>
                  <a href="Logovanje.php" class="btn btn-outline-danger">Saznaj više</a>
              </div>
            </div>
          </div>
          <?php
          if($rezultat->num_rows == 1){
            ?>
                <div class="NemaRezlutataDopuna"></div>
            <?php
            }
        }
      }
      else{
          ?>
            <div class="NemaRezlutata">
                  <h1>Trenutno nema dostupnih predstava</h1>
            </div>
          <?php
      }
      ?>
    </section>

    <footer>
      <p class="container">Copywrite &copy; 2025 | Aleksa Kotroman | ITS student</p>
    </footer>

  </main>

  <script src="../js/bootstrap.bundle.min.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>