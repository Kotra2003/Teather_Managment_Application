<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Poruke.css">
    <title>Izmjena glumca</title>
</head>
<body>
    <?php
    require "konekcija.php";
    $GlumacID = $_POST["GlumacID"];
    $Ime = $_POST["Ime"];
    $Link = $_POST["Link"];
    $Informacije = $_POST["Informacije"];

    $provjeraSql = "SELECT * FROM glumac WHERE ImePrezime = '$Ime' AND GlumacID != $GlumacID";
    $rezultat = $mysqli->query($provjeraSql);
    
    if ($rezultat->num_rows > 0) {
    ?>
        <div class="NeuspjehPoruka">
            <h1>
                Greška! Glumac <?php echo $Ime?> već postoji u sistemu!
            </h1>
        </div>
        <script>
            function povratak() {
                window.location.href = "IzmjenaGlumca.php";
            }

            document.body.addEventListener("click", povratak);

            setTimeout(function(){
                window.location.href = "IzmjenaGlumca.php";
            }, 3000);
        </script>
     <?php
    }else if ($GlumacID == "" || $Ime == "" || $Link == "" || $Informacije == "") {
        ?>
            <div class="NeuspjehPoruka">
                <h1>
                    Izmjena nije moguća! Svi podaci su obavezni!;
                </h1>
            </div>
            <script>
                function povratak() {
                    window.location.href = "IzmjenaGlumca.php";
                }

                document.body.addEventListener("click", povratak);

                setTimeout(function(){
                    window.location.href = "IzmjenaGlumca.php";
                }, 3000);
        </script>
         <?php
        } else if($Ime != "" && $Link != "" && $Informacije != ""){
            
            $sql = "UPDATE glumac SET ImePrezime = '" . $Ime . "', Link = '" . $Link . "', Informacije = '" . $Informacije .
             "' WHERE GlumacID = '" . $GlumacID . "'";
            
            if ($mysqli->query($sql)) {
            ?>
    
            <div class="UspjehPoruka">
                <h1>
                    Podaci glumca su uspješno izmjenjeni!
                </h1>
            </div>
            <script>
                function povratak() {
                    window.location.href = "IzmjenaGlumca.php";
                }

                document.body.addEventListener("click", povratak);

                setTimeout(function(){
                    window.location.href = "IzmjenaGlumca.php";
                }, 3000);
            </script>
    
            <?php
             } else {
                 echo "<script>alert('Došlo je do greške prilikom registracije. Pokušajte ponovo.');</script>";
             }
         }
     ?>
</body>
</html>


