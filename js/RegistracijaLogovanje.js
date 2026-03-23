async function ProvjeraRegistracije(event) {
    event.preventDefault();  

    var Korisnickoime = document.RegistracijaForma.KorisnickoIme.value.trim();
    var Email = document.RegistracijaForma.Email.value.trim();
    var BrojTelefona = document.RegistracijaForma.BrojTelefona.value.trim();
    var Sifra = document.RegistracijaForma.Sifra.value.trim();
    var SifraPotvrda = document.RegistracijaForma.SifraPotvrda.value.trim();

    
    if (Korisnickoime == "") {
        document.getElementById("KorisnickoImePoruka").innerHTML = "<p style='color:red'>*Korisničko ime je obavezno</p>";
    } else {
        document.getElementById("KorisnickoImePoruka").innerHTML = "";
    }

    var SablonEmail =/^[a-z0-9]{2,32}(\.[a-z0-9]{2,32})?\@[a-z]{2,32}\.([a-z]{2,6}\.)?[a-z]{2,6}$/;
    var rezEmail = Email.match(SablonEmail)
    if (Email == "") {
        document.getElementById("EmailPoruka").innerHTML = "<p style='color:red'>*Email adresa je obavezna</p>";
    }else if(rezEmail==null){
        document.getElementById("EmailPoruka").innerHTML = "<p style='color:red'>*Nepravilan unos email adrese</p>";
    } else {
        document.getElementById("EmailPoruka").innerHTML = "";
    }

    var SablonBrojTelefona =/^06[5-6]{1}\s[0-9]{3,4}\s[0-9]{3}$/; 
    var rezBrojTelefona = BrojTelefona.match(SablonBrojTelefona)
    if (BrojTelefona == "") {
        document.getElementById("BrojTelefonaPoruka").innerHTML = "<p style='color:red'>*Broj telefona je obavezan</p>";
    }else if(rezBrojTelefona==null){
        document.getElementById("BrojTelefonaPoruka").innerHTML = "<p style='color:red'>*Nepravilan unos broja telefona</p>";
    }
    else {
        document.getElementById("BrojTelefonaPoruka").innerHTML = "";
    }

    var SablonSifra = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@,!#^&%$*])[A-Za-z\d@,!#^&%$*]{8,}$/; 
    var rezSifra = Sifra.match(SablonSifra)
    if (Sifra == "") {
        document.getElementById("SifraPoruka").innerHTML = "<p style='color:red'>*Šifra je obavezna</p>";
    }else if(rezSifra == null){
        document.getElementById("SifraPoruka").innerHTML = "<p style='color:red'>*Šifra nije dovoljno kompleksna</p>";
    }else {
        document.getElementById("SifraPoruka").innerHTML = "";
    }

    if (SifraPotvrda == "") {
        document.getElementById("SifraPotvrdaPoruka").innerHTML = "<p style='color:red'>*Potvrda šifre je obavezna</p>";
    }else if(Sifra != SifraPotvrda){
        document.getElementById("SifraPotvrdaPoruka").innerHTML = "<p style='color:red'>*Unesene vrijednosti se ne poklapaju</p>";
    }else {
        document.getElementById("SifraPotvrdaPoruka").innerHTML = "";
    }

    
    if (Korisnickoime != "" && Email != "" && BrojTelefona != "" && Sifra != ""&& rezEmail != null && rezBrojTelefona != null && rezSifra != null && SifraPotvrda != "" && SifraPotvrda == Sifra) {
        document.RegistracijaForma.submit();
    }
}

async function ProvjeraLogovanja(event){
    event.preventDefault();  
    
    var Korisnickoime = document.FormaLogovanje.KorisnickoIme.value.trim();
    var Sifra = document.FormaLogovanje.Sifra.value.trim();

    if (Korisnickoime == "") {
        document.getElementById("KorisnickoImePoruka").innerHTML = "<p style='color:red'>*Korisničko ime je obavezno</p>";
    } else {
        document.getElementById("KorisnickoImePoruka").innerHTML = "";
    }

    if (Sifra == "") {
        document.getElementById("SifraPoruka").innerHTML = "<p style='color:red'>*Šifra je obavezna</p>";
    }
    else {
        document.getElementById("SifraPoruka").innerHTML = "";
    }

    if (Korisnickoime != "" && Sifra != "") {
        document.FormaLogovanje.submit(); 
    }
}

async function ProvjeraIzmejnePodataka(event){
    event.preventDefault();  
    
    var Korisnickoime = document.FormaLogovanje.KorisnickoIme.value.trim();
    var Sifra = document.FormaLogovanje.Sifra.value.trim();

    if (Korisnickoime == "") {
        document.getElementById("KorisnickoImePoruka").innerHTML = "<p style='color:red'>*Korisničko ime je obavezno</p>";
    } else {
        document.getElementById("KorisnickoImePoruka").innerHTML = "";
    }

    var SablonSifra = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@,!#^&%$*])[A-Za-z\d@,!#^&%$*]{8,}$/; 
    var rezSifra = Sifra.match(SablonSifra)
    if (Sifra == "") {
        document.getElementById("SifraPoruka").innerHTML = "<p style='color:red'>*Šifra je obavezna</p>";
    }else if(rezSifra == null){
        document.getElementById("SifraPoruka").innerHTML = "<p style='color:red'>*Šifra mora da sadrži 8 ili više karaktera<br>*Mora da sadrži bar 1 malo slovo<br>*Mora da sadrži bar 1 veliko slovo<br>*Mora da sadrži bar 1 broj<br>*Mora da sadrži bar 1 specijalni karakter</p>";
    }else {
        document.getElementById("SifraPoruka").innerHTML = "";
    }

    if (Korisnickoime != "" && rezSifra != null) {
        document.FormaLogovanje.submit(); 
    }
}

