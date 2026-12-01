<?php
// Overzichtspagina: alle games in een tabel (admin-paneel)

//1. Verbinding
require_once 'config/conn.php';

//2. Query: alle games, alfabetisch op naam
$query = "SELECT id, naam, afbeelding_url, platform, genre, releasedatum, status, rating FROM games ORDER BY naam";

//3. Prepare
$statement = $pdo->prepare($query);

//4. Execute
$statement->execute([]);

//5. Fetchall
$games = $statement->fetchAll();

// Tellen hoeveel games er per status zijn (voor de tegels bovenaan)
$speeltNu = 0;
$wishlist = 0;
$uitgespeeld = 0;

foreach ($games as $game) {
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
// We halen die game op, zodat we de popup kunnen tonen.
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
        <p class="pagina-sub"><?php echo count($games); ?> games in je lijst</p>
    </div>
    <a class="btn btn-primary" href="formulier.php">+ Game toevoegen</a>
</div>

<?php if (isset($_GET['msg'])) {
    echo "<div class='msg'>" . htmlspecialchars($_GET['msg']) . "</div>";
} ?>

<section class="stats">
    <div class="stat">
        <span class="stat-getal"><?php echo count($games); ?></span>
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

    <?php if (count($games) == 0) { ?>

        <p class="paneel-leeg">Er staan nog geen games in de lijst.</p>

    <?php } else { ?>

        <table class="games">
            <thead>
                <tr>
                    <th>#</th>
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
                        <td class="admin-id">#<?php echo $game['id']; ?></td>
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
