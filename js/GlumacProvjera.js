async function ProvjeraGlumca(event){
    event.preventDefault();  
    
    var Ime = document.Unesi.Ime.value.trim();
    var Link = document.Unesi.Link.value.trim();
    var Informacije = document.Unesi.Informacije.value.trim();

    if (Ime == "") {
        document.getElementById("ImePoruka").innerHTML = "<label style='color:red;font-size:medium'>*Ime je obavezno</label>";
    } else {
        document.getElementById("ImePoruka").innerHTML = "";
    }

    if (Link == "") {
        document.getElementById("LinkPoruka").innerHTML = "<label style='color:red;font-size:medium'>*Link je obavezan</label>";
    } else {
        document.getElementById("LinkPoruka").innerHTML = "";
    }

    if (Informacije == "") {
        document.getElementById("InformacijePoruka").innerHTML = "<label style='color:red;font-size:medium'>*Informacije su obavezne</label>";
    } else {
        document.getElementById("InformacijePoruka").innerHTML = "";
    }

    if(Ime != "" && Link != "" && Informacije != ""){
        document.Unesi.submit(); 
    }
}