<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="css/Poruke.css">
    <title>Provjera podataka</title>
</head>
<body>
<?php
    require "konekcija.php";

    session_start();

    $_SESSION["KorisnickoImeR"] = $_POST["KorisnickoIme"];
    $_SESSION["Sifra"] = $_POST["Sifra"];

    $sql = "SELECT * FROM radnik WHERE KorisnickoIme LIKE '" . $_SESSION["KorisnickoImeR"] . "' AND Sifra LIKE '" . $_SESSION["Sifra"] . "'";

    if($rezultat = $mysqli->query($sql))
        {               
            if(!$red = $rezultat->fetch_assoc())
            {
                ?>
                    <div class="NeuspjehPoruka">
                        <h1>
                              Greška! Uneseni podaci se ne poklapaju!
                        </h1>
                    </div>
                    <script>
                        function povratak() {
                            window.location.href = "LogovanjeRadnika.html";
                        }

                        document.body.addEventListener("click", povratak);

                        setTimeout(function(){
                        window.location.href = "LogovanjeRadnika.html";
                        }, 3000);
                    </script>
                <?php
            }
            else if($red["Aktivan"] == 0)
            {
                ?>
                    <div class="NeuspjehPoruka">
                        <h1>
                              Greška! Ovaj nalog je deaktiviran!
                        </h1>
                    </div>
                    <script>
                        function povratak() {
                            window.location.href = "LogovanjeRadnika.html";
                        }

                        document.body.addEventListener("click", povratak);

                        setTimeout(function(){
                        window.location.href = "LogovanjeRadnika.html";
                        }, 3000);
                    </script>
                <?php
            }
            else{
                $_SESSION["Admin"] = $red["Admin"];
                header("Location:Radnik/Pocetna.php");
            }
            
        }
?>
</body>
</html>