async function BiranjePredstave(event){
    let select = document.querySelector('select[name="IzabranaPredstava"]');
    let IzabranaPredstava = select.value;
    
    document.Forma.Posalji.value = IzabranaPredstava;

    document.Forma.submit();
}