<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/BrisanjeRezervacija.css" rel="stylesheet">
    <title>Brisanje rezervacija</title>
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
       <h4 class="NaslovKartice">Rezervacije</h4>
        <div class="Informacije d-flex justify-content-between align-items-center">
            <h4>
                <?php echo $_SESSION["KorisnickoImeR"]; ?>
            </h4>
            <button class="btn btn-outline-danger dugme"
                onclick="window.location.href='../Index.php'">Odjavi se</button>
            <button class="btn btn-outline-primary dugme"
                onclick="window.location.href='../Radnik/Pocetna.php'">Meni</button>
        </div>
        <div class="card">
            <div class="card-body">
            <ul class="nav nav-tabs" style="margin-bottom: 20px;">
                <li class="nav-item">
                  <a class="nav-link " href="PregledRezervacija.php">Unos novih</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link active" href="BrisanjeRezervacija.php">Brisanje</a>
                </li>
              </ul>
                    <?php 
                    $sql = "SELECT * FROM `rezervacija` r JOIN `korisnik` k ON r.KorisnikID = k.KorisnikID JOIN `predstava` p ON r.PredstavaID = p.PredstavaID";
                    if ($rezultat = $mysqli->query($sql)) {
                        while ($red = $rezultat->fetch_assoc()) {
                    ?>
                    <form name="Unesi" class="InformacijeZaUnos" action="BrisanjeRezervacije.php" method="post">
                    <div class="d-flex justify-content-between align-items-center Glumci">

                        <?php if($red["NaIme"] == null){ ?> <h5><?php echo $red["KorisnickoIme"]?></h5> <?php }else{ ?> <h5><?php echo $red["NaIme"]?></h5> <?php } ?>
                        <h5><?php echo $red["Naziv"]?></h5>
                        <h5><?php echo $red["DatumOdrzavanja"]?></h5>
                        <h5><?php echo $red["Sjediste"]?></h5>

                        <?php if($red["Kupljena"]==1){ ?>

                                <p class="kupljena-tekst">Kupljena</p>

                        <?php }else{ ?>

                            <button type="submit" name="Otkazi" class="btn btn-outline-danger dugmeZaBrisanje">Otkaži</button>

                        <?php } ?>

                        <input type="hidden" name="RezervacijaID" value="<?php echo $red["RezervacijaID"]?>">
                    </div>
                    </form>
                    <?php
                        }
                    }
                    ?>
            </div>
        </div>
    </div>
</body>

</html>