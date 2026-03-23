async function BrisanjeKartice(event) {
    event.preventDefault();

    // Pronalazimo formu koja je roditelj dugmeta na koje je korisnik kliknuo
    let dugme = event.target; // Dugme "X" koje je kliknuto
    let forma = dugme.closest("form"); // Najbliža <form> koja sadrži to dugme

    // Ako smo pronašli odgovarajuću formu, šaljemo je
    if (forma) {
        forma.submit();
    }
}
