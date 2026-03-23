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
  <title>O nama</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/ONama.css" rel="stylesheet">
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
      <h1 class="display-6">O nama</h1>
    </header>

    <section class="card mb-3 p-3 container">
        <p>Gradsko pozorište „Jazavac“ predstavlja novo kulturno središte Banje Luke, smešteno u sklopu sportske dvorane
          „Obilićevo“, u naselju Mejdan (Obilićevo). Osnovano 2006. godine, ovo pozorište simbolizuje nastojanje da se
          grad obogati jednim modernim umetničkim prostorom posvećenim pozorišnoj umetnosti, sa posebnim fokusom na
          mlade
          talente i savremene kulturne tendencije.
        </p>
      
        <div class="row">
          <div class="col-md-6">
            <img height="300" src="../images/Istorijat1.jpg" alt="Istoriska slika">
          </div>
          <div class="col-md-6">
            <img height="300" src="../images/Istorijat2.jpg" alt="Istoriska slika">
          </div>
        </div>
        <h3>Istorija</h3>
        <p>Gradsko pozorište „Jazavac“ je osnovano 26. aprila 2006. godine u Banjoj Luci, sa idejom da bude utočište za
          mlade profesionalne glumce i novoizgrađeni centar pozorišnog stvaralaštva. Osnivači su bili troje mladih
          glumaca, diplomaca Akademije umetnosti Univerziteta u Banjoj Luci, vođeni željom da naprave prostor u kojem će
          mladi umetnici dobiti priliku da razvijaju svoje karijere i doprinesu kulturnom životu grada.
        </p>
      </section>


    <article class="card mb-3 p-3 container">

        <h3>Kontakt</h3>
        <p><strong>Adresa:</strong> Carice Milice 9, 78000 Banja Luka, BiH</p>
        <p><strong>Telefon:</strong> <a href="tel:+38751462887">+387 51 462 887</a></p>
        <p><strong>Fax:</strong> <a href="tel:+38751462887">+387 51 462 887</a></p>
        <p>(radnim danom od 10 do 14h i svaki dan osim nedjelje od 16 do 20h)</p>
        <p><a href="mailto:gpjazavac@gmail.com">gpjazavac@gmail.com</a></p>

        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2832.812473183345!2d17.188485876236072!3d44.76423907107111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x475e033d2c0011b7%3A0x844107f05600287e!2sJazavac!5e0!3m2!1sen!2srs!4v1736534142325!5m2!1sen!2srs"
          width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </article>


    <footer class="mt-5">
      <p class="container">Copywrite &copy; 2025 | Aleksa Kotroman | ITS student</p>
    </footer>
  </main>

  <script src="../js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>