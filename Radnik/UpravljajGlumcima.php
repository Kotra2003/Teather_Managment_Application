<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Logovanje.css">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/UpravljajGlumcima.css" rel="stylesheet">
    <script src="../js/GlumacProvjera.js"></script>
    <title>Glumci</title>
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
      <h4><?php echo $_SESSION["KorisnickoImeR"]; ?></h4>
      <button class="btn btn-outline-danger dugme" onclick="window.location.href='../Index.php'">Odjavi se</button>
      <button class="btn btn-outline-primary dugme" onclick="window.location.href='../Radnik/Pocetna.php'">Meni</button>
    </div>

    <div class="card" >
        <div class="card-body">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                  <a class="nav-link active" href="UpravljajGlumcima.php">Unos novog</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="BrisanjeGlumca.php">Brisanje</a>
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
              <form name="Unesi" class="InformacijeZaUnos" action="UnosenjeNovogGlumca.php" method="post">
                <label for="Ime">Ime i prezime:</label>
                <div>
                    <input type="text" id="Ime" name="Ime" placeholder="Uneiste ime i prezime glumca">
                    <label id="ImePoruka"></label>
                </div>

                <label for="Link">Link za vikipediju:</label>
                <div>
                    <input type="text" id="Link" name="Link" placeholder="Uneiste link za vikipediju">
                    <label id="LinkPoruka"></label>
                </div>

                <label for="Informacije">Informacije:</label>
                <div>
                    <textarea name="Informacije" id="Informacije" placeholder="Unesite informacije za glumca"></textarea>
                    <label id="InformacijePoruka"></label>
                </div>

                <button id="UnosGlumca" type="submit" class="btn btn-outline-primary" onclick="ProvjeraGlumca(event)">Unesi novog glumca</button>
              </form>
          </div>
      </div>
    </div>
</body>
</html>