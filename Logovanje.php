<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <title>Prijava</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/Logovanje.css" rel="stylesheet">
</head>

<body>
    <main>
        <section>
            <h1 class="text-center mb-4">Prijava</h1>
            <form method="post" name="FormaLogovanje" action="Provjera.php">
                <div class="mb-3">
                    <label for="KorisnickoIme" class="form-label">Korisničko ime</label>
                    <input type="text" class="form-control" name="KorisnickoIme" placeholder="Unesite svoje korisničko ime" >
                    <p id="KorisnickoImePoruka"></p>
                </div>
                <div class="mb-3">
                    <label for="Sifra" class="form-label">Šifra</label>
                    <input type="password" class="form-control" name="Sifra" placeholder="Unesite svoju šifu" >
                    <p id="SifraPoruka"></p>
                </div>
                <button type="submit" class="btn btn-outline-primary" onclick="ProvjeraLogovanja(event)">Prijavi se</button><br>
                <button id="DugmeZaOdustajanje" class="btn btn-outline-danger" type="button" onclick="window.location.href='Index.php'">Odustani</button>
                <p class="text-center mt-3">
                    <a href="Registracija.php" class="text-decoration-none text-light">Nemate nalog?</a>
                    -
                    <a href="LogovanjeRadnika.html" class="text-decoration-none text-light">Zaposleni?</a>
                </p>
            </form>
        </section>
    </main>

    <script src="../js/bootstrap.bundle.min.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="../js/RegistracijaLogovanje.js" sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>