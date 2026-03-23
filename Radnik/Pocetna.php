<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
  <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
  <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/RadnikMeni.css">
  <title>Početna</title>
</head>

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoImeR"]==""){
  header("Location: ../index.php");
}
?>

<body>
  <div> 
    <div class="Informacije d-flex justify-content-between align-items-center"> 
      <h4>Nalog: <?php echo $_SESSION["KorisnickoImeR"];?></h4>
      <button class="btn btn-outline-danger" onclick="window.location.href='../Index.php'">Odjavi se</button>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
        <a href="../Radnik/NalogRadnika.php">
          <div class="card">
            <img src="../images/RadnikMeni/Radnik.jpg" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Nalog</h5>
            </div>
          </div>
        </a>
      </div>
      <div class="col">
        <a href="../Radnik/UpravljajGlumcima.php">
          <div class="card">
            <img src="../images/RadnikMeni/Glumac.jpg" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Glumci</h5>
            </div>
          </div>
        </a>
      </div>
      <div class="col">
        <a href="../Radnik/PregledRezervacija.php">
          <div class="card">
            <img src="../images/RadnikMeni/Rezervacije.jpg" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Rezervacije</h5>
            </div>
          </div>
        </a>
      </div>
      <div class="col">
        <a href="../Radnik/UpravljajPredstavama.php">
          <div class="card">
            <img src="../images/RadnikMeni/Predstave.jpg" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Predstave</h5>
            </div>
          </div>
        </a>
      </div>
      <?php if($_SESSION["Admin"] == true) { ?>
        <div class="col">
        <a href="../Radnik/UpravljajRadnicima.php">
          <div class="card">
            <img src="../images/RadnikMeni/Radnici.jpg" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Radnici</h5>
            </div>
          </div>
        </a>
      </div>
      <div class="col">
        <a href="../Radnik/UpravljajKorisnicima.php">
          <div class="card">
            <img src="../images/RadnikMeni/Klijenti.jpg" class="card-img-top" alt="Slika nije dostupna">
            <div class="card-body">
              <h5 class="card-title">Korisinici</h5>
            </div>
          </div>
        </a>
      </div>
      <?php } ?>  
    </div>
  </div>
</body>

</html>

