<?php
// Overzichtspagina: alle games in een tabel

//1. Verbinding
require_once 'config/conn.php';

//2. Query: alle games, alfabetisch op naam
$query = "SELECT id, naam, afbeelding_url, platform, status, rating, notitie FROM games ORDER BY naam";

//3. Prepare
$statement = $pdo->prepare($query);

//4. Execute
$statement->execute([]);

//5. Fetchall
$games = $statement->fetchAll();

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

<div class="title-row">
    <h1>Games</h1>
    <a class="btn btn-primary" href="formulier.php">+ Game toevoegen</a>
</div>

<?php if (isset($_GET['msg'])) {
    echo "<div class='msg'>" . htmlspecialchars($_GET['msg']) . "</div>";
} ?>

<?php if (count($games) === 0): ?>
    <p class="leeg">Er staan nog geen games in de lijst.</p>
<?php else: ?>
    <table class="games">
        <thead>
            <tr>
                <th>Afbeelding</th>
                <th>Naam</th>
                <th>Platform</th>
                <th>Status</th>
                <th>Rating</th>
                <th>Korte notities</th>
                <th>Acties</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($games as $game): ?>
                <tr>
                    <td>
                        <?php
                        // Geen plaatje? Dan tonen we het placeholder-icoon
                        $plaatje = $game['afbeelding_url'] ?: 'img/dummypicture.png';
                        ?>
                        <img class="thumb" src="<?= htmlspecialchars($plaatje) ?>" alt="Afbeelding van <?= htmlspecialchars($game['naam']) ?>"
                             onerror="this.onerror=null; this.src='img/dummypicture.png';">
                    </td>
                    <td><?= htmlspecialchars($game['naam']) ?></td>
                    <td><?= htmlspecialchars($game['platform']) ?></td>
                    <td><?= htmlspecialchars($game['status']) ?></td>
                    <td><?= $game['rating'] === null ? '-' : (int) $game['rating'] . '/5' ?></td>
                    <td><?= htmlspecialchars($game['notitie'] ?? '') ?></td>
                    <td>
                        <a class="btn btn-small" href="game-bekijken.php?id=<?= (int) $game['id'] ?>">Bekijken</a>
                        <a class="btn btn-small" href="game-bewerken.php?id=<?= (int) $game['id'] ?>">Bewerken</a>
                        <a class="btn btn-small" href="games.php?verwijder=<?= (int) $game['id'] ?>">Verwijderen</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php if ($teVerwijderen) { ?>
    <!-- Popup: weet je zeker dat je deze game wilt verwijderen? -->
    <div class="popup-achtergrond">
        <div class="popup">
            <h2>Game verwijderen?</h2>
            <p>Weet je zeker dat je <strong><?php echo htmlspecialchars($teVerwijderen['naam']); ?></strong> wilt verwijderen? Dit kan niet ongedaan worden gemaakt.</p>

            <form action="<?php echo $base_url; ?>/app/Http/Controllers/gamesController.php" method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo $teVerwijderen['id']; ?>">

                <button type="submit" class="btn btn-primary">Verwijderen</button>
                <a class="btn" href="games.php">Annuleren</a>
            </form>
        </div>
    </div>
<?php } ?>

<?php require __DIR__ . '/includes/footer.php'; ?>