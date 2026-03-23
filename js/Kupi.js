async function Kupovina(event){
    event.preventDefault()

    let select = document.querySelector('select[name="Sjediste"]');
    let IzabranoSjediste = select.value;
    document.Forma.Posalji.value = IzabranoSjediste;
    document.Forma.submit();
}

async function ProvjeraKupovine(event){
    event.preventDefault();
    var BrojKartice = document.FormaKupovina.BrojKartice.value.trim();
    var SablonBrojKartice =/^[0-9]{4}\s[0-9]{4}\s[0-9]{4}\s[0-9]{4}$/;
    var rezBrojKartice = BrojKartice.match(SablonBrojKartice)
    if (BrojKartice == "") {
        document.getElementById("BrojKarticePoruka").innerHTML = "<p style='color:red'>*Broj kartice je obavezan</p>";
    }else if(rezBrojKartice==null){
        document.getElementById("BrojKarticePoruka").innerHTML = "<p style='color:red'>*Kartica mora da sadrži 16 cifara</p>";
    }else {
        document.getElementById("BrojKarticePoruka").innerHTML = "";
    }

    var DatumVazenja = document.FormaKupovina.DatumVazenja.value.trim();
    var SablonDatumVazenja = /^(0[1-9]|1[0-2])\/(2[5-9]|[3-9][0-9])$/;
    var rezDatumVazenja = DatumVazenja.match(SablonDatumVazenja)
    if (DatumVazenja == "") {
        document.getElementById("DatumVazenjaPoruka").innerHTML = "<p style='color:red'>*Datum vazenja je obavezan</p>";
    }else if(rezDatumVazenja==null){
        document.getElementById("DatumVazenjaPoruka").innerHTML = "<p style='color:red'>*Neispravan datum vazenja</p>";
    }else {
        document.getElementById("DatumVazenjaPoruka").innerHTML = "";
    }

    var CVC = document.FormaKupovina.CVC.value.trim();
    var SablonCVC = /^[0-9]{3,4}$/;
    var rezCVC = CVC.match(SablonCVC)
    if (CVC == "") {
        document.getElementById("CVCPoruka").innerHTML = "<p style='color:red'>*CVC/CVV kod je obavezan</p>";
    }else if(rezCVC==null){
        document.getElementById("CVCPoruka").innerHTML = "<p style='color:red'>*CVC/CVV kod mora da sadrzi 3 do 4 cifre</p>";
    }else {
        document.getElementById("CVCPoruka").innerHTML = "";
    }

    if(BrojKartice != "" && SablonBrojKartice != null && DatumVazenja != "" && 
        rezDatumVazenja != null && CVC != "" && rezCVC != null){
            document.FormaKupovina.submit();
    }
}