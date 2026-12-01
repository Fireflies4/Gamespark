// hamburgermenu
var hamburger = document.getElementById('hamburger');
var menu = document.getElementById('menu');

function menuOpenDicht() {
    if (menu.className == 'open') {
        menu.className = '';
        hamburger.className = 'hamburger';
    } else {
        menu.className = 'open';
        hamburger.className = 'hamburger open';
    }
}

hamburger.addEventListener('click', menuOpenDicht);
