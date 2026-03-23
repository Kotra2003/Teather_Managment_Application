async function BiranjeGlumca(event){
    event.preventDefault();  
    
    let select = document.querySelector('select[name="IzabranoIme"]');
    let izabranoIme = select.value;
    
    document.Forma.Posalji.value = izabranoIme;

    document.Forma.submit();
}