<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Najbolje i najnovije predstave svih žanrova!">
    <meta name="keywords" content="Pozorište | Banjaluka | gpj | Jazavac | Predstave">
    <meta name="author" content="Aleksa Kotroman | aleksa.kotroman03@gmail.com">
    <title>Registracija</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/Registracija.css">
</head>
<body>
    <main>
        <section>
            <h1 class="text-center mb-4">Registracija</h1>
            <form method="post" name="RegistracijaForma" action="ProvjeraR.php">
                <div class="form-container">
                    <div class="mb-3">
                        <label for="KorisnickoIme" class="form-label">Korisničko ime</label>
                        <input type="text" class="form-control" name="KorisnickoIme" placeholder="Mile03@_">
                        <p id="KorisnickoImePoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="Email" class="form-label">Email adresa</label>
                        <input type="text" class="form-control" name="Email" placeholder="ime.prezime@gmail.com">
                        <p id="EmailPoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="BrojTelefona" class="form-label">Broj telefona</label>
                        <input type="text" class="form-control" name="BrojTelefona" placeholder="065 000 111">
                        <p id="BrojTelefonaPoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="Sifra" class="form-label">Šifra</label>
                        <input type="password" class="form-control" name="Sifra" placeholder="ds3bn21*e?@">
                        <p id="SifraPoruka"></p>
                    </div>
                    <div class="mb-3">
                        <label for="SifraPotvrda" class="form-label">Šifra Potvrda</label>
                        <input type="password" class="form-control" name="SifraPotvrda" placeholder="ds3Bn21*e?@">
                        <p id="SifraPotvrdaPoruka"></p>
                    </div>
                </div>

                <!-- Dugmad -->
                <div class="form-buttons">
                    <button name="Registruj" class="btn btn-outline-primary" type="button" onclick="ProvjeraRegistracije(event)">Registruj se</button>
                    <button type="button" class="btn btn-outline-danger" onclick="window.location.href='Index.php'">Odustani</button>
                </div>

                <!-- Link -->
                <p class="text-center mt-3">
                     <a href="Logovanje.php" class="text-decoration-none text-light">Već imate nalog?</a>
                </p>
            </form>
        </section>
    </main>
</body>
    <script src="../js/RegistracijaLogovanje.js"></script>
</html>
