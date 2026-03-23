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
  <title>Galerija</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/Galerija.css" rel="stylesheet">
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
      <h1 class="display-6 text-center mb-4">Galerija</h1>
    </header>

    <section class="container card mb-3 p-3">
      <div class="row">
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija1.jpg" alt="Galerija1">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija2.jpg" alt="Galerija2">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija3.jpg" alt="Galerija3">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija4.jpg" alt="Galerija4">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija5.jpg" alt="Galerija5">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija6.jpg" alt="Galerija6">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija7.jpg" alt="Galerija7">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija8.jpg" alt="Galerija8">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija9.jpg" alt="Galerija9">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija10.jpg" alt="Galerija10">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija11.jpg" alt="Galerija11">
        </div>
        <div class="col-md-4 mb-4">
          <img class="galrija-slike img-fluid" src="../images/Galerija/Galerija12.jpg" alt="Galerija12">
        </div>
      </div>
    </section>

    <footer>
      <p class="container">Copywrite &copy; 2025 | Aleksa Kotroman | ITS student</p>
    </footer>

  </main>

  <script src="../js/bootstrap.bundle.min.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>