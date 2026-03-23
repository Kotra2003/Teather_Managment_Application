<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/IzmjenaGlumca.css" rel="stylesheet">

    <script src="../js/IzmjenaGlumca.js"></script>
    <script src="../js/GlumacProvjera.js"></script>
    <title>Izmjena glumaca</title>
</head>

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoImeR"]==""){
  header("Location: ../index.php");
}

$GlumcaID = "";
$Ime = "";
$Link = "";
$Informacije = "";

if(isset($_POST["Posalji"])){
    $izabranoIme = $_POST["Posalji"]; 

    $sql = "SELECT * FROM `glumac` WHERE ImePrezime = '$izabranoIme'";
    $rezultat = $mysqli->query($sql);
    
    if ($red = $rezultat->fetch_assoc()) {
        $GlumacID = $red["GlumacID"];
        $Ime = $red["ImePrezime"];
        $Link = $red["Link"];
        $Informacije = $red["Informacije"];
    }
}
?>

<body>
    <div >
    <h4 class="NaslovKartice">Glumci</h4>
    <div class="Informacije d-flex justify-content-between align-items-center"> 
      <h4><?php echo $_SESSION["KorisnickoImeR"]; ?></h4>
      <button class="btn btn-outline-danger dugme" onclick="window.location.href='../Index.php'">Odjavi se</button>
      <button class="btn btn-outline-primary dugme" onclick="window.location.href='../Radnik/Pocetna.php'">Meni</button>
    </div>

    <div class="card" >
        <div class="card-body">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                  <a class="nav-link" href="UpravljajGlumcima.php">Unos novog</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="BrisanjeGlumca.php">Brisanje</a>
                </li>
                <?php
                        if($_SESSION["Admin"] == 1){
                            ?> <li class="nav-item"><a class="nav-link active" href="IzmjenaGlumca.php">Izmjena</a></li> <?php
                        }
                    ?>
                <li class="nav-item">
                  <a class="nav-link" href="UnosSlikeGlumca.php">Slika</a>
                </li>
              </ul>

              <!-- Forma za odabri glumca -->
              <form name="Forma" method="post" action="IzmjenaGlumca.php">
                <input type="hidden" name="Posalji">
              </form>
              <!-- Forma za odabri glumca -->

              <!-- Forma za izmejnu glumca -->
              <form name="Unesi" class="InformacijeZaUnos" action="IzmjeniGlumca.php" method="post">
                <label for="Ime">Ime i prezime:</label>
              
                <div class="d-flex justify-content-between align-items-center">
                      <div>
                          <input type="text" id="Ime" name="Ime" placeholder="Uneiste ime i prezime glumca" value="<?php echo $Ime?>">
                          <label id="ImePoruka"></label>
                      </div>
                      <select name="IzabranoIme" onchange="BiranjeGlumca(event)">
                      <option value="1" disabled selected style="display:none">Glumac</option> 
                    <?php 
                      $sql = "SELECT * FROM glumac";
                      if ($rezultat = $mysqli->query($sql)) {
                        while ($red = $rezultat->fetch_assoc()) {
                    ?>
                      <option value="<?php echo $red["ImePrezime"]?>"> <?php echo $red["ImePrezime"]?> </option>
                    <?php
                      }
                    }
                    ?>
                      </select>
                </div>

                <label for="Link">Link za vikipediju:</label>
                <div>
                      <input type="text" id="Link" name="Link" placeholder="Uneiste link za vikipediju" value="<?php echo $Link?>">
                      <label id="LinkPoruka"></label>
                </div>

                <label for="Informacije">Informacije:</label>
                <div>
                      <textarea name="Informacije" id="Informacije" placeholder="Unesite informacije za glumca"><?php echo $Informacije?></textarea>
                      <label id="InformacijePoruka"></label>
                </div>

                <button id="UnosGlumca" type="submit" class="btn btn-outline-primary" onclick="ProvjeraGlumca(event)">Potrvdi izmjenu</button>

                <input type="hidden" name="GlumacID" value="<?php echo $GlumacID?>">
              </form>
              <!-- Forma za izmejnu glumca -->
        </div>
    </div>
    </div>
</body>
</html>