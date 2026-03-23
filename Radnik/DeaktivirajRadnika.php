<?php
    require "konekcija.php";

    $RadnikID = $_POST["RadnikID"];
    $Ime = $_POST["Ime"];

    $Brisi = "UPDATE `radnik` SET Aktivan = 0 WHERE RadnikID = $RadnikID";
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
    <title>Deaktivacija</title>
</head>

<body>
    <div class="UspjehPoruka">
        <h1>
            Nalog radnika <?php echo $Ime?> je uspješno deaktiviran!
        </h1>
    </div>
</body>
<script>
    function povratak() {
        window.location.href = "BrisanjeRadnika.php";
    }

    document.body.addEventListener("click", povratak);

    setTimeout(function () {
        window.location.href = "BrisanjeRadnika.php";
    }, 3000);
</script>

</html>