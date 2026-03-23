<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/BrisanjeGlumaca.css" rel="stylesheet">
    <title>Brisanje glumaca</title>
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
    <h4 class="NaslovKartice">Glumci</h4>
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
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link" href="UpravljajGlumcima.php">Unos novog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="BrisanjeGlumca.php">Brisanje</a>
                    </li>
                    <?php
                        if($_SESSION["Admin"] == 1){
                            ?> <li class="nav-item"><a class="nav-link" href="IzmjenaGlumca.php">Izmjena</a></li> <?php
                        }
                    ?>
                    <li class="nav-item">
                        <a class="nav-link" href="UnosSlikeGlumca.php">Slika</a>
                    </li>
                </ul>
                    <?php 
                    $sql = "SELECT * FROM glumac";
                    if ($rezultat = $mysqli->query($sql)) {
                        while ($red = $rezultat->fetch_assoc()) {
                    ?>
                    <form name="Unesi" class="InformacijeZaUnos" action="ObrisiGlumca.php" method="post">
                    <div class="d-flex justify-content-between align-items-center Glumci">
                        <h5><?php echo $red["ImePrezime"]?></h5>
                        <button class="btn btn-outline-danger dugmeZaBrisanje">Obriši</button>
                        <input type="hidden" name="GlumacID" value="<?php echo $red["GlumacID"]?>">
                        <input type="hidden" name="Ime" value="<?php echo $red["ImePrezime"]?>">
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