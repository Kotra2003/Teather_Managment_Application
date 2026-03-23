<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <title>Brisanje kartice</title>
</head>

<?php
require "konekcija.php";
session_start();
if($_SESSION["KorisnickoIme"]==""){
    header("Location: ../index.php");
}

$KarticaID = $_POST["KarticaID"]; 

$sql = "DELETE FROM kartice WHERE `KarticaID` = '$KarticaID'";
$mysqli->query($sql);
header("Location: Kupi.php");
?>

<body>
</body>
</html>