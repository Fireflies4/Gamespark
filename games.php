<?php
// Overzichtspagina: alle games in een tabel (admin-paneel), met filters

//1. Verbinding
require_once 'config/conn.php';

// Toegestane waardes (dezelfde als in het formulier)
$platformen = ['PC', 'PlayStation 5', 'PlayStation 4', 'Xbox Series X/S', 'Xbox One', 'Nintendo Switch', 'Nintendo Switch 2', 'Mobiel', 'Anders'];
$genres     = ['Actie', 'Actie-avontuur', 'Avontuur', 'Battle royale', 'Educatief', 'Horror', 'Metroidvania', 'MMO', 'Open wereld', 'Party', 'Platformer', 'Puzzel', 'Racen', 'Ritme', 'Roguelike', 'RPG', 'Sandbox', 'Shooter', 'Simulatie', 'Sport', 'Strategie', 'Survival', 'Vechtspel', 'Visual novel', 'Anders'];
$statussen  = ['Wishlist', 'In bezit', 'Speelt nu', 'Uitgespeeld'];
$ratings    = ['1', '2', '3', '4', '5'];

// Releasejaren: alleen de jaren die echt in de lijst voorkomen
$statement = $pdo->query("SELECT DISTINCT YEAR(releasedatum) AS jaar FROM games ORDER BY jaar DESC");
$jaren = array_map('strval', array_column($statement->fetchAll(), 'jaar'));

// De gekozen filters uit de link halen, bijvoorbeeld: games.php?status=Wishlist&platform=PC
$platform = trim($_GET['platform'] ?? '');
$genre    = trim($_GET['genre'] ?? '');
$status   = trim($_GET['status'] ?? '');
$rating   = trim($_GET['rating'] ?? '');
$jaar     = trim($_GET['jaar'] ?? '');

// Alleen waardes uit onze eigen lijsten gebruiken (whitelist), de rest negeren we
if (!in_array($platform, $platformen, true)) {
    $platform = '';
}
if (!in_array($genre, $genres, true)) {
    $genre = '';
}
if (!in_array($status, $statussen, true)) {
    $status = '';
}
if (!in_array($rating, $ratings, true)) {
    $rating = '';
}
if (!in_array($jaar, $jaren, true)) {
    $jaar = '';
}

// Per gekozen filter een voorwaarde (WHERE) met een placeholder
$voorwaarden = [];
$parameters  = [];

if ($platform !== '') {
    // Platform staat als "PC, Mobiel" in de database. FIND_IN_SET zoekt een exact platform in die lijst,
    // zodat "Nintendo Switch" niet ook "Nintendo Switch 2" vindt.
    $voorwaarden[] = "FIND_IN_SET(:platform, REPLACE(platform, ', ', ','))";
    $parameters[':platform'] = $platform;
}
if ($genre !== '') {
    // Ook genre kan een lijst zijn ("RPG, Actie")
    $voorwaarden[] = "FIND_IN_SET(:genre, REPLACE(genre, ', ', ','))";
    $parameters[':genre'] = $genre;
}
if ($status !== '') {
    $voorwaarden[] = "status = :status";
    $parameters[':status'] = $status;
}
if ($rating !== '') {
    // Minimaal zoveel sterren
    $voorwaarden[] = "rating >= :rating";
    $parameters[':rating'] = $rating;
}
if ($jaar !== '') {
    $voorwaarden[] = "YEAR(releasedatum) = :jaar";
    $parameters[':jaar'] = $jaar;
}

$filterActief = count($voorwaarden) > 0;

//2. Query
if (!$filterActief) {
    // Geen filter: geen gebruikersinvoer in de query, dus direct uitvoeren
    $statement = $pdo->query("SELECT id, naam, afbeelding_url, platform, genre, releasedatum, status, rating FROM games ORDER BY naam");
} else {
    // Wel filters: alle voorwaarden aan elkaar met AND, de waardes via placeholders
    $query = "SELECT id, naam, afbeelding_url, platform, genre, releasedatum, status, rating FROM games
              WHERE " . implode(' AND ', $voorwaarden) . "
              ORDER BY naam";

    //3. Prepare
    $statement = $pdo->prepare($query);

    //4. Execute
    $statement->execute($parameters);
}

//5. Fetchall
$games = $statement->fetchAll();


$statement = $pdo->query("SELECT status FROM games");
$alleGames = $statement->fetchAll();

// Tellen hoeveel games er per status zijn (voor de tegels bovenaan)
$speeltNu = 0;
$wishlist = 0;
$uitgespeeld = 0;

foreach ($alleGames as $game) {
    if ($game['status'] == 'Speelt nu') {
        $speeltNu++;
    }
    if ($game['status'] == 'Wishlist') {
        $wishlist++;
    }
    if ($game['status'] == 'Uitgespeeld') {
        $uitgespeeld++;
    }
}

// Op "Verwijderen" geklikt? Dan staat er bijvoorbeeld games.php?verwijder=3 in de link.
$teVerwijderen = false;
$verwijderId = $_GET['verwijder'] ?? null;

if (is_numeric($verwijderId)) {
    $query = "SELECT id, naam FROM games WHERE id = :id";
    $statement = $pdo->prepare($query);
    $statement->execute([
        ":id" => $verwijderId
    ]);
    $teVerwijderen = $statement->fetch();
}

$paginaTitel = 'Games';
$actief = 'games';
require __DIR__ . '/includes/header.php';
?>

<div class="pagina-kop">
    <div>
        <span class="sectie-label">Overzicht van je games</span>
        <h1>Een overzicht van al je games.</h1>
        <p class="pagina-sub"><?php echo count($alleGames); ?> games in je lijst</p>
    </div>
    <a class="btn btn-primary" href="formulier.php">+ Game toevoegen</a>
</div>

<?php if (isset($_GET['msg'])) {
    echo "<div class='msg'>" . htmlspecialchars($_GET['msg']) . "</div>";
} ?>

<section class="stats">
    <div class="stat">
        <span class="stat-getal"><?php echo count($alleGames); ?></span>
        <span class="stat-label">Games in totaal</span>
    </div>
    <div class="stat">
        <span class="stat-getal"><?php echo $speeltNu; ?></span>
        <span class="stat-label">Speelt nu</span>
    </div>
    <div class="stat">
        <span class="stat-getal"><?php echo $wishlist; ?></span>
        <span class="stat-label">Op de wishlist</span>
    </div>
    <div class="stat">
        <span class="stat-getal"><?php echo $uitgespeeld; ?></span>
        <span class="stat-label">Uitgespeeld</span>
    </div>
</section>

<div class="paneel">
    <div class="paneel-kop">
        <h2>Alle games</h2>
        <span class="paneel-aantal"><?php echo count($games); ?> resultaten</span>
    </div>

    <!-- Filters: een GET-formulier naar dezelfde pagina, bijvoorbeeld games.php?status=Wishlist&platform=PC -->
    <form action="" method="GET" class="filters">
        <div class="filter-veld">
            <label for="platform">Platform</label>
            <select name="platform" id="platform">
                <option value="">Alle platforms</option>
                <?php foreach ($platformen as $optie) { ?>
                    <option value="<?php echo htmlspecialchars($optie); ?>" <?php echo $platform === $optie ? 'selected' : ''; ?>><?php echo htmlspecialchars($optie); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="filter-veld">
            <label for="genre">Genre</label>
            <select name="genre" id="genre">
                <option value="">Alle genres</option>
                <?php foreach ($genres as $optie) { ?>
                    <option value="<?php echo htmlspecialchars($optie); ?>" <?php echo $genre === $optie ? 'selected' : ''; ?>><?php echo htmlspecialchars($optie); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="filter-veld">
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="">Alle statussen</option>
                <?php foreach ($statussen as $optie) { ?>
                    <option value="<?php echo htmlspecialchars($optie); ?>" <?php echo $status === $optie ? 'selected' : ''; ?>><?php echo htmlspecialchars($optie); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="filter-veld">
            <label for="rating">Rating</label>
            <select name="rating" id="rating">
                <option value="">Alle ratings</option>
                <?php foreach ($ratings as $optie) { ?>
                    <option value="<?php echo $optie; ?>" <?php echo $rating === $optie ? 'selected' : ''; ?>><?php echo $optie; ?> sterren of meer</option>
                <?php } ?>
            </select>
        </div>

        <div class="filter-veld">
            <label for="jaar">Releasejaar</label>
            <select name="jaar" id="jaar">
                <option value="">Alle jaren</option>
                <?php foreach ($jaren as $optie) { ?>
                    <option value="<?php echo $optie; ?>" <?php echo $jaar === $optie ? 'selected' : ''; ?>><?php echo $optie; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="filter-knoppen">
            <button class="btn btn-small btn-primary">Filter</button>
            <?php if ($filterActief) { ?>
                <a class="btn btn-small" href="games.php">Filters wissen</a>
            <?php } ?>
        </div>
    </form>

    <?php if (count($games) == 0 && $filterActief) { ?>

        <p class="paneel-leeg">Geen games gevonden met deze filters.</p>

    <?php } elseif (count($games) == 0) { ?>

        <p class="paneel-leeg">Er staan nog geen games in de lijst.</p>

    <?php } else { ?>

        <table class="games">
            <thead>
                <tr>
                    <th>Game</th>
                    <th>Platform</th>
                    <th>Status</th>
                    <th>Rating</th>
                    <th>Releasedatum</th>
                    <th class="rechts">Acties</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($games as $game) { ?>

                    <?php
                    // Geen plaatje? Dan tonen we het donkere dummy-plaatje
                    if ($game['afbeelding_url'] == '') {
                        $plaatje = 'img/dummypicture-donker.png';
                    } else {
                        $plaatje = $game['afbeelding_url'];
                    }

                    // Geen genre? Dan een streepje
                    if ($game['genre'] == '') {
                        $genre = '-';
                    } else {
                        $genre = $game['genre'];
                    }

                    // Rating als getal (0 als er geen rating is), voor de sterren
                    if ($game['rating'] == '') {
                        $rating = 0;
                    } else {
                        $rating = $game['rating'];
                    }

                    // Class voor de kleur van het status-label: "In bezit" wordt "label-in-bezit"
                    $statusClass = 'label-' . str_replace(' ', '-', strtolower($game['status']));
                    ?>

                    <tr>
                        <td>
                            <div class="admin-game">
                                <img class="admin-thumb" src="<?php echo htmlspecialchars($plaatje); ?>" alt="<?php echo htmlspecialchars($game['naam']); ?>">
                                <div>
                                    <a class="game-titel" href="game-bekijken.php?id=<?php echo $game['id']; ?>"><?php echo htmlspecialchars($game['naam']); ?></a>
                                    <span class="game-genre"><?php echo htmlspecialchars($genre); ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="admin-klein"><?php echo htmlspecialchars($game['platform']); ?></td>
                        <td><span class="label <?php echo htmlspecialchars($statusClass); ?>"><?php echo htmlspecialchars($game['status']); ?></span></td>
                        <td class="admin-sterren">
                            <?php
                            // 5 sterren: gevulde sterren voor de rating, de rest grijs
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '<span class="ster-aan">&#9733;</span>';
                                } else {
                                    echo '<span class="ster-uit">&#9733;</span>';
                                }
                            }
                            ?>
                        </td>
                        <td class="admin-klein"><?php echo date('d-m-Y', strtotime($game['releasedatum'])); ?></td>
                        <td>
                            <!-- Bekijken gaat via de naam van de game, dus hier alleen bewerken en verwijderen -->
                            <div class="acties rechts">
                                <a class="btn btn-small" href="game-bewerken.php?id=<?php echo $game['id']; ?>">Bewerken</a>
                                <a class="btn btn-small btn-gevaar" href="games.php?verwijder=<?php echo $game['id']; ?>">Verwijderen</a>
                            </div>
                        </td>
                    </tr>

                <?php } ?>
            </tbody>
        </table>

    <?php } ?>
</div>

<?php if ($teVerwijderen) { ?>
    <!-- Popup: weet je zeker dat je deze game wilt verwijderen? -->
    <div class="popup-achtergrond">
        <div class="popup">
            <h2>Game verwijderen?</h2>
            <p>Weet je zeker dat je <strong><?php echo htmlspecialchars($teVerwijderen['naam']); ?></strong> wilt verwijderen? Dit kan niet ongedaan worden gemaakt.</p>

            <form action="<?php echo $base_url; ?>/app/Http/Controllers/gamesController.php" method="POST">
                <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo $teVerwijderen['id']; ?>">

                <button type="submit" class="btn btn-primary">Verwijderen</button>
                <a class="btn" href="games.php">Annuleren</a>
            </form>
        </div>
    </div>
<?php } ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
