<?php
// Over ons: wie zit er achter GameSpark en wat kun je ermee
$paginaTitel = 'Over ons';
$actief = 'over-ons';
require 'includes/header.php';
?>

<!-- Introductie: tekst links, foto van Liam rechts -->
<section class="over-hero">
    <div class="over-hero-tekst">
        <span class="home-label">Over ons</span>
        <h1>Gemaakt door een gamer, voor gamers.</h1>
        <p>Hoi, ik ben Liam, de oprichter van GameSpark. Ik speel games op allerlei platforms en raakte steeds het overzicht kwijt: wat heb ik al, wat speel ik nu en wat wil ik nog kopen?</p>
        <p>Daarom is er GameSpark: één plek waar al je games staan, met je eigen status, rating en notities.</p>
    </div>

    <img class="over-foto" src="img/Liam.png" alt="Liam, oprichter van GameSpark">
</section>

<!-- Wat je met GameSpark kunt doen -->
<div class="sectie-kop">
    <h2>Wat je met GameSpark doet</h2>
</div>

<section class="over-kaarten">
    <div class="over-kaart">
        <span class="over-nummer">01</span>
        <h3>Alles op één plek</h3>
        <p>Zet al je games in één lijst, van PC en PlayStation tot Xbox, Switch en mobiel.</p>
    </div>

    <div class="over-kaart">
        <span class="over-nummer">02</span>
        <h3>Weet waar je staat</h3>
        <p>Geef elke game een status: Wishlist, In bezit, Speelt nu of Uitgespeeld.</p>
    </div>

    <div class="over-kaart">
        <span class="over-nummer">03</span>
        <h3>Geef je mening</h3>
        <p>Geef een rating van 1 tot 5 sterren en schrijf een korte notitie bij elke game.</p>
    </div>

    <div class="over-kaart">
        <span class="over-nummer">04</span>
        <h3>Onthoud elke tip</h3>
        <p>Noteer wie je een game heeft aangeraden, zodat je nooit meer een goede tip vergeet.</p>
    </div>
</section>

<!-- Afsluiter met knoppen -->
<section class="over-actie">
    <div>
        <h2>Klaar om te beginnen?</h2>
        <p>Voeg je eerste game toe en houd je collectie vanaf nu bij.</p>
    </div>

    <div class="home-knoppen">
        <a class="btn btn-primary" href="formulier.php">+ Game toevoegen</a>
        <a class="btn" href="games.php">Bekijk alle games</a>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
