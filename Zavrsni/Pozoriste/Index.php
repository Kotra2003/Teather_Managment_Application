<?php
require "konekcija.php";

session_start();

$_SESSION["KorisnickoIme"] = "";
$_SESSION["KorisnickoImeR"] = "";

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
  <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
  <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
  <title>Gradsko pozorište Jazavac</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/Pocetna.css" rel="stylesheet">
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
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  Repertoar
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="Tragedije.php">Tragedije</a></li>
                  <li><a class="dropdown-item" href="Komedija.php">Komedije</a></li>
                  <li><a class="dropdown-item" href="Lutkarska.php">Lutkarske</a></li>
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  <li><a class="dropdown-item" href="Sve.php">Sve</a></li>
                </ul>
              </li>
            </ul>
            <button class="btn btn-outline-primary px-4" onclick="window.location.href='Logovanje.php'">Prijavi se</button>
          </div>
        </div>
      </nav>

      <h1 class="display-6">Gradsko pozorište Jazavac</h1>
    </header>

    <!--Pocetak Kartica-->
    <section class="container">
      <div class="row row-cols-1 row-cols-md-2 g-5">
        <div class="col">
          <div class="card kartice-slike">
            <img src="images/SlikaNajbolje.png" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Najnovije</h5>
              <p class="card-text">Doživite uzbuđenje na sceni uz naše najnovije i najuzbudljivije predstave.
                Svaka predstava donosi jedinstvenu priču, strastvene izvedbe i magiju pozorišta koja će vas
                ostaviti bez daha. Ne propustite priliku da budete deo nezaboravnog iskustva!</p>
              <button type="button" class="btn btn-outline-danger" onclick="window.location.href='Najnovije.php'">Pregledaj</button>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card kartice-slike">
            <img src="images/ZaMalisane.jpg" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Za naše mališane</h5>
              <p class="card-text">Uđite u svet čarolije i zabave namenjen najmlađima! Naše predstave za decu
                donose smeh, poučne priče i nezaboravne avanture koje će očarati celu porodicu. Pridružite nam se
                i otkrijte radost pozorišta kroz dečije oči!</p>
              <button type="button" class="btn btn-outline-danger" onclick="window.location.href='ZaNaseMalisane.php'">Pregledaj</button>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--Zavrsetak Kartica-->

        <!-- <script>
          function prikaziDimenzije() {
            let sirina = window.innerWidth;
            let visina = window.innerHeight;
            document.getElementById("dimenzijeEkrana").innerHTML = 
              `Širina ekrana: ${sirina}px, Visina ekrana: ${visina}px`;
            }

            window.onload = prikaziDimenzije;
            window.onresize = prikaziDimenzije; // Ažurira dimenzije ako se promeni veličina ekrana
        </script>
        <div class="container mt-3">
          <p id="dimenzijeEkrana" class="fw-bold text-center"></p>
        </div> -->

    
    <!--Pocetak Slajdera-->
    <article>
      <div id="carouselExampleAutoplaying" class="carousel slide mt-4" data-bs-ride="carousel">
        <div class="carousel-inner">
          <?php
          // Učitavamo predstave iz baze, a za svaku se prikazuje slika u slajderu
          $sql = "SELECT * FROM predstava ORDER BY PredstavaID DESC LIMIT 4";
          $rezultat = $mysqli->query($sql);
          if ($rezultat && $rezultat->num_rows > 0) {
            $active = true;
            while ($red = $rezultat->fetch_assoc()) {
              ?>
              <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                <img src="images/Predstave/<?php echo $red["Naziv"]; ?>.jpg" class="d-block sladjer-slike" alt="<?php echo $red["Naziv"]; ?>">
              </div>
              <?php
              $active = false; // samo prvi element je aktivan
            }
          } else {
            // Ako nema predstava u bazi, prikaži default sliku
            ?>
            <div class="carousel-item active">
              <img src="images/Predstave/Jazavac.jpg"  class="d-block sladjer-slike" alt="Pozoriste jazavac">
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
    <!--Zavrsetak Slajdera-->

    <div class="card mb-3 container kartice-slike">
      <img src="images/Glummci2.png" class="card-img-top" alt="Slika nije dostupna">
      <div class="card-body">
        <h5 class="card-title">Naši junaci</h5>
        <p class="card-text">Pozivamo vas da se upoznate sa talentovanim glumcima koji donose magiju na našu scenu.
          Svaki od njih svojim jedinstvenim nastupima čini naše predstave nezaboravnim. Njihova posvećenost i
          strast prema pozorištu oživljavaju likove i donose emocije koje nećete zaboraviti. Kliknite ispod da otkrijete
          više o njima i saznate sve o njihovim ulogama i iskustvima!</p>
        <button type="button" class="btn btn-outline-danger" onclick="window.location.href='Glumci.php'">Pregledaj</button>
      </div>
    </div>
    <footer>
      <p class="container">Copywrite &copy; 2025 | Aleksa Kotroman | ITS student</p>
    </footer>
  </main>

  <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>
