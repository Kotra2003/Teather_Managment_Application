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
  <title>Početna</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/Pocetna.css" rel="stylesheet">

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

      <h1 class="display-6 ">Gradsko pozorište Jazavac</h1>
    </header>

    <section class="container">
      <div class="row row-cols-1 row-cols-md-2 g-5">
        <div class="col">
          <div class="card kartice-slike">
            <img src="../images/SlikaNajbolje.png" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Najnovije</h5>
              <p class="card-text">Doživite uzbuđenje na sceni uz naše najnovije i
                najuzbudljivije predstave. Svaka predstava donosi
                jedinstvenu priču, strastvene izvedbe
                i magiju pozorišta koja će vas ostaviti bez daha. Ne propustite
                priliku da budete deo nezaboravnog iskustva!</p>
              <button type="button" class="btn btn-outline-danger"
                onclick="window.location.href='NajnovijeKorisnik.php'">Pregledaj</button>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card kartice-slike">
            <img src="../images/ZaMalisane.jpg" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Za naše mališane</h5>
              <p class="card-text">Uđite u svet čarolije i zabave namenjen najmlađima! Naše predstave za
                decu donose smeh, poučne priče i nezaboravne avanture koje će očarati celu porodicu.
                Pridružite nam se i otkrijte radost pozorišta kroz dečije oči!</p>
              <button type="button" class="btn btn-outline-danger"
                onclick="window.location.href='ZaNaseMalisaneKorisnik.php'">Pregledaj</button>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <article>
      <div id="carouselExampleAutoplaying" class="carousel slide mt-4" data-bs-ride="carousel">
        <div class="carousel-inner">
          <?php
          // Učitavamo predstave iz baze, a za svaku se prikazuje slika u slajderu
          $sql = "SELECT * FROM predstava ORDER BY PredstavaID DESC LIMIT 4";
          $result = $mysqli->query($sql);
          if ($result && $result->num_rows > 0) {
            $active = true;
            while ($red = $result->fetch_assoc()) {
              ?>
              <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                <img src="../images/Predstave/<?php echo $red["Naziv"]; ?>.jpg" class="d-block sladjer-slike" alt="<?php echo $red["Naziv"]; ?>">
              </div>
              <?php
              $active = false; // samo prvi element je aktivan
            }
          } else {
            // Ako nema predstava u bazi, prikaži default sliku
            ?>
            <div class="carousel-item active">
                <img src="../images/Predstave/Jazavac.jpg"  class="d-block sladjer-slike" alt="Pozoriste jazavac">
            </div>
            <?php
          }
          ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
          data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Nazad</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
          data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Naprijed</span>
        </button>
      </div>
    </article>

    <div class="card mb-3 container kartice-slike">
      <img src="../images/Glummci2.png" class="card-img-top" alt="Slika nije dostupna">
      <div class="card-body">
        <h5 class="card-title">Naši junaci</h5>
        <p class="card-text">Pozivamo vas da se upoznate sa talentovanim glumcima koji donose magiju na našu scenu.
          Svaki od njih svojim jedinstvenim nastupima čini naše predstave nezaboravnim.
          Njihova posvećenost i strast prema pozorištu oživljavaju likove i donose emocije koje nećete zaboraviti.
          Kliknite ispod da otkrijete više o njima i saznate sve o njihovim ulogama i iskustvima!</p>
        <button type="button" class="btn btn-outline-danger"
          onclick="window.location.href='GlumciKorisnik.php'">Pregledaj</button>
      </div>
    </div>

    <footer>
      <p class="container">Copywrite &copy; 2025 | Aleksa Kotroman | ITS student</p>
    </footer>

  </main>

  <script src="../js/bootstrap.bundle.min.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>