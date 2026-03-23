<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoImeR"]==""){
    header("Location: ../index.php");
  }

$img = ""; 

if(isset($_FILES["Slika"])){
    if($_FILES["Slika"]["type"] == "image/jpeg" || $_FILES["Slika"]["type"] == "image/png"){
        $lokacija = $_FILES["Slika"]["tmp_name"];
        $destinacija = "../images/Predstave/" . $_FILES["Slika"]["name"];
        
        if(move_uploaded_file($lokacija, $destinacija)){
            $_SESSION["upload_slike_predstave"] = $destinacija; 
            $img = "<img src=\"$destinacija\" width='500'>";
        } else {
            echo "Greška pri učitavanju slike!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/UnosSlikePredstave.css" rel="stylesheet">

    <script src="../js/IzmjenaGlumca.js"></script>
    <title>Unos slike predstave</title>
</head>
<body>
    <div>
    <h4 class="NaslovKartice">Predstave</h4>
        <div class="Informacije d-flex justify-content-between align-items-center"> 
            <h4><?php echo $_SESSION["KorisnickoImeR"]; ?></h4>
            <button class="btn btn-outline-danger dugme" onclick="window.location.href='../Index.php'">Odjavi se</button>
            <button class="btn btn-outline-primary dugme" onclick="window.location.href='../Radnik/Pocetna.php'">Meni</button>
        </div>

        <div class="card">
            <div class="card-body">
                <ul class="nav nav-tabs">
                    <li class="nav-item"><a class="nav-link" href="UpravljajPredstavama.php">Unos nove</a></li>
                    <li class="nav-item"><a class="nav-link" href="BrisanjePredstava.php">Brisanje</a></li>
                    <?php
                        if($_SESSION["Admin"] == 1){
                            ?> <li class="nav-item"><a class="nav-link" href="IzmjenaPredstava.php">Izmjena</a></li> <?php
                        }
                    ?>
                    <li class="nav-item"><a class="nav-link active" href="UnosSlikePredstave.php">Slika</a></li>
                </ul>

                <form action="UnosSlikePredstave.php" method="POST" enctype="multipart/form-data">
                    <label for="Slika" id="DugmeZaUnosSlike" class="btn btn-outline-info">Izaberi sliku</label>
                    <input type="file" id="Slika" name="Slika" class="d-none">                  
                    <input class="btn btn-outline-primary" id="SlikaDugme" type="submit" value="Postavi sliku">
                </form>

                <div class="mt-3 text-center">
                    <?php 
                    if(isset($_SESSION["upload_slike_predstave"])) {
                        echo "<img src='" . $_SESSION["upload_slike_predstave"] . "' class='PostavljenaSlika'>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
