<?php
    require "konekcija.php";

    $PredstavaID = $_POST["PredstavaID"];
    $Naziv = $_POST["Naziv"];

    $Brisi = "DELETE FROM `predstava` WHERE PredstavaID = $PredstavaID";
    $mysqli->query($Brisi);

    $Brisi = "DELETE FROM `rezervacija` WHERE PredstavaID = $PredstavaID";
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
    <title>Brisanje predstave</title>
</head>

<body>
    <div class="UspjehPoruka">
        <h1>
            Predstava <?php echo $Naziv?> je uspješno obrisana!
        </h1>
    </div>
</body>
<script>
    function povratak() {
        window.location.href = "BrisanjePredstava.php";
    }

    document.body.addEventListener("click", povratak);

    setTimeout(function () {
        window.location.href = "BrisanjePredstava.php";
    }, 3000);
</script>

</html>