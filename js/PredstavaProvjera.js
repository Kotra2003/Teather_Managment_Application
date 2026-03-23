async function ProvjeraPredstave(event){
    event.preventDefault();  
    
    var Naziv = document.Unesi.Naziv.value.trim();
    var Datum = document.Unesi.Datum.value.trim();
    var Vrijeme = document.Unesi.Vrijeme.value.trim();
    var Cijena = document.Unesi.Cijena.value.trim();

    if (Naziv == "") {
        document.getElementById("NazivPoruka").innerHTML = "<label style='color:red;font-size:medium'>*Naziv predstave je obavezan</label>";
    } else {
        document.getElementById("NazivPoruka").innerHTML = "";
    }

    if (Datum == "") {
        document.getElementById("DatumPoruka").innerHTML = "<label style='color:red;font-size:medium'>*Datum odrzavanja je obavezan</label>";
    } else {
        document.getElementById("DatumPoruka").innerHTML = "";
    }

    if (Vrijeme == "") {
        document.getElementById("VrijemePoruka").innerHTML = "<label style='color:red;font-size:medium'>*Vrijeme odrzavanja je obavezano</label>";
    } else {
        document.getElementById("VrijemePoruka").innerHTML = "";
    }

    if (Cijena == "") {
        document.getElementById("CijenaPoruka").innerHTML = "<label style='color:red;font-size:medium'>*Cijena je obavezana</label>";
    } else {
        document.getElementById("CijenaPoruka").innerHTML = "";
    }

    if(Naziv != "" && Datum != "" && Vrijeme != "" && Cijena != ""){
        document.Unesi.submit(); 
    }
}