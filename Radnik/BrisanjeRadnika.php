<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/BrisanjeRadnika.css" rel="stylesheet">
    <title>Brisanje radnika</title>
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
        <h4 class="NaslovKartice">Radnici</h4>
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
                        <a class="nav-link" href="UpravljajRadnicima.php">Unos novog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="BrisanjeRadnika.php">Brisanje</a>
                    </li>
                </ul>
                    <?php 
                    $sql = "SELECT * FROM radnik";
                    if ($rezultat = $mysqli->query($sql)) {
                        while ($red = $rezultat->fetch_assoc()) {
                            if($red["RadnikID"] != 2){
                    ?>
                    <div class="d-flex justify-content-between align-items-center Glumci">
                        <h7><?php echo $red["KorisnickoIme"] ?></h7>
                        <h7><?php echo $red["Email"] ?></h7>
                        <h7><?php echo $red["BrojTelefona"] ?></h7>
                        <div>

                        <?php if ($red["Aktivan"] == 1) { ?>
                            <form action="DeaktivirajRadnika.php" method="post" style="display:inline;">
                                <input type="hidden" name="RadnikID" value="<?php echo $red["RadnikID"] ?>">
                                <input type="hidden" name="Ime" value="<?php echo $red["KorisnickoIme"] ?>">
                                <button class="btn btn-outline-warning dugmeZaBrisanje" type="submit">Deaktiviraj</button>
                            </form>
                        <?php }else{ ?>
                            <form action="AktivirajRadnika.php" method="post" style="display:inline;">
                                <input type="hidden" name="RadnikID" value="<?php echo $red["RadnikID"] ?>">
                                <input type="hidden" name="Ime" value="<?php echo $red["KorisnickoIme"] ?>">
                                <button class="btn btn-outline-info dugmeZaBrisanje" type="submit">Aktiviraj</button>
                            </form>
                        <?php }?>

                        <form action="ObrisiRadnika.php" method="post" style="display:inline;">
                            <input type="hidden" name="RadnikID" value="<?php echo $red["RadnikID"] ?>">
                            <input type="hidden" name="Ime" value="<?php echo $red["KorisnickoIme"] ?>">
                            <button class="btn btn-outline-danger dugmeZaBrisanje" type="submit">Obriši</button>
                            </form>
                         </div>
                    </div>

                    <?php
                            }
                        }
                    }
                    ?>
            </div>
        </div>
    </div>
</body>

</html>