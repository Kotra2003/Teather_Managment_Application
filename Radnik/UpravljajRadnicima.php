<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/UpravljajRadnicima.css" rel="stylesheet">
    
    <script src="../js/RegistracijaLogovanje.js"></script>
    <title>Radnici</title>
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
    <h4 class="NaslovKartice">Radnici</h4>
    <div class="Informacije d-flex justify-content-between align-items-center"> 
      <h4><?php echo $_SESSION["KorisnickoImeR"]; ?></h4>
      <button class="btn btn-outline-danger dugme" onclick="window.location.href='../Index.php'">Odjavi se</button>
      <button class="btn btn-outline-primary dugme" onclick="window.location.href='../Radnik/Pocetna.php'">Meni</button>
    </div>

    <div class="card">
        <div class="card-body">
            <ul class="nav nav-tabs" style="margin-bottom: 20px;">
                <li class="nav-item">
                  <a class="nav-link active" href="UpravljajRadnicima.php">Unos novog</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="BrisanjeRadnika.php">Brisanje</a>
                </li>
              </ul>
              <form method="post" name="RegistracijaForma" action="UnosenjeNovogRadnika.php">
                <div class="PodaciZaUnos">
                    <label for="KorisnickoIme" class="form-label">Korisničko ime:</label>
                    <input  type="text"  name="KorisnickoIme" placeholder="Mile03@_">
                    <p id="KorisnickoImePoruka"></p>
                </div>
                <div class="PodaciZaUnos">
                    <label for="Email" class="form-label">Email adresa:</label>
                    <input  type="text"  name="Email" placeholder="ime.prezime@gmail.com" >
                    <p id="EmailPoruka"></p>
                </div>
                <div class="PodaciZaUnos">
                    <label for="BrojTelefona" class="form-label">Broj telefona:</label>
                    <input  type="text" name="BrojTelefona" placeholder="065 000 111" >
                    <p id="BrojTelefonaPoruka"></p>
                </div>
                <div class="PodaciZaUnos">
                    <label for="Sifra" class="form-label">Šifra:</label>
                    <input  type="password"  name="Sifra" placeholder="ds3bn21*e?@" >
                    <p id="SifraPoruka"></p>
                </div>
                <div class="PodaciZaUnos">
                    <label for="SifraPotvrda" class="form-label">Potvrda šifra:</label>
                    <input  type="password"  name="SifraPotvrda" placeholder="ds3bn21*e?@" >
                    <p id="SifraPotvrdaPoruka"></p>
                </div>


                <button name="Registruj" class="btn btn-outline-primary" type="submit" onclick="ProvjeraRegistracije(event)">Registruj novog radnika</button><br>
            </form>
        </div>
    </div>
    </div>
</body>
</html>