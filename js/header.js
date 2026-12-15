// Header: als je naar beneden scrolt, schuift de tekst "GameSpark" omhoog en gaat het logo naar het midden

var header = document.getElementsByClassName('site-header')[0];

function headerBijwerken() {
    // Meer dan 50 pixels naar beneden gescrold? Dan krijgt de header de class "gescrold"
    if (window.scrollY > 50) {
        header.className = 'site-header gescrold';
    } else {
        header.className = 'site-header';
    }
}

window.addEventListener('scroll', headerBijwerken);

// Ook meteen bij het laden, voor als de pagina al naar beneden gescrold opent
headerBijwerken();
