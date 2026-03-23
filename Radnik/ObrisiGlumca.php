<?php
    require "konekcija.php";

    $GlumacID = $_POST["GlumacID"];
    $Ime = $_POST["Ime"];

    $Brisi = "DELETE FROM `glumac` WHERE GlumacID = $GlumacID";
    $mysqli->query($Brisi);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <link rel="stylesheet" href="../css/Poruke.css">
    <title>Brisanje glumca</title>
</head>

<body>
    <div class="UspjehPoruka">
        <h1>
            Glumac <?php echo $Ime?> je uspješno obrisan!
        </h1>
    </div>
</body>
<script>
    function povratak() {
        window.location.href = "BrisanjeGlumca.php";
    }

    document.body.addEventListener("click", povratak);

    setTimeout(function () {
        window.location.href = "BrisanjeGlumca.php";
    }, 2500);
</script>

</html>