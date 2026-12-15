<?php
// Formulier: nieuwe game toevoegen
require_once __DIR__ . '/db.php';

function e($tekst) {
    return htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8');
}

$statussen  = ['Wishlist', 'In bezit', 'Speelt nu', 'Uitgespeeld'];
$platformen = ['PC', 'PlayStation 5', 'PlayStation 4', 'Xbox Series X/S', 'Xbox One', 'Nintendo Switch', 'Nintendo Switch 2', 'Mobiel', 'Anders'];
$genres     = ['Actie', 'Actie-avontuur', 'Avontuur', 'Battle royale', 'Educatief', 'Horror', 'Metroidvania', 'MMO', 'Open wereld', 'Party', 'Platformer', 'Puzzel', 'Racen', 'Ritme', 'Roguelike', 'RPG', 'Sandbox', 'Shooter', 'Simulatie', 'Sport', 'Strategie', 'Survival', 'Vechtspel', 'Visual novel', 'Anders'];
$toegestaan = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
$minJaar    = 1950;          // oudste toegestane releasejaar
$maxJaar    = date('Y') + 2; // huidig jaar + 2, zodat aankomende games ook kunnen

$fouten = [];
$naam = $platform = $genre = $releasedatum = $status = $rating = $url = $notities = $aangeraden_door = '';
$gekozenGenres = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $naam     = trim($_POST['naam'] ?? '');
    $platform = $_POST['platform'] ?? '';
    if (!is_string($platform)) {
        $platform = '';
    }
    $gekozenGenres = $_POST['genre'] ?? [];
    if (!is_array($gekozenGenres)) {
        $gekozenGenres = [];
    }
    $genre    = implode(', ', $gekozenGenres); // ['RPG', 'Actie'] wordt "RPG, Actie"
    $releasedatum     = trim($_POST['releasedatum'] ?? '');
    $status   = $_POST['status'] ?? '';
    $rating   = $_POST['rating'] ?? '';
    $url      = trim($_POST['afbeelding_url'] ?? '');
    $notities = trim($_POST['notities'] ?? '');
    $aangeraden_door = trim($_POST['aangeraden_door'] ?? '');

    // Alleen naam, platform, genre en releasedatum ingevuld? Dan wordt de status automatisch Wishlist
    $geenUpload = !isset($_FILES['afbeelding']) || $_FILES['afbeelding']['error'] === UPLOAD_ERR_NO_FILE;
    if ($status === '' && $genre !== '' && $rating === '' && $url === '' && $notities === '' && $geenUpload) {
        $status = 'Wishlist';
    }

    // CSRF-check:
    if (!isset($_POST['token']) || $_POST['token'] != $_SESSION['token']) {
        $fouten[] = 'Ongeldig formulier, probeer het opnieuw.';
    }

    // Validatie
    if ($naam === '' || strlen($naam) > 100) {
        $fouten[] = 'Vul een naam in (maximaal 100 tekens).';
    }
    if (!in_array($platform, $platformen, true)) {
        $fouten[] = 'Kies een geldig platform.';
    }
    if (array_diff($gekozenGenres, $genres)) {
        $fouten[] = 'Kies alleen geldige genres.';
    }
    // Releasedatum moet een echte datum zijn, met een jaar tussen $minJaar en $maxJaar
    $datum = DateTime::createFromFormat('Y-m-d', $releasedatum);
    if ($releasedatum == '') {
        $fouten[] = "Vul een releasedatum in.";
    } elseif (!$datum || $datum->format('Y-m-d') !== $releasedatum) {
        $fouten[] = "Vul een geldige releasedatum in.";
    } elseif ($datum->format('Y') < $minJaar || $datum->format('Y') > $maxJaar) {
        $fouten[] = "Het releasejaar moet tussen $minJaar en $maxJaar liggen.";
    }
    if (!in_array($status, $statussen)) {
        $fouten[] = 'Kies een geldige status.';
    }
    if ($rating !== '' && !in_array($rating, ['1', '2', '3', '4', '5'])) {
        $fouten[] = 'De rating moet tussen 1 en 5 liggen.';
    }
    if (strlen($notities) > 280) {
        $fouten[] = 'De notities mogen maximaal 280 tekens zijn.';
    }
    if (strlen($aangeraden_door) > 80) {
        $fouten[] = 'Aangeraden door mag maximaal 80 tekens zijn.';
    }
    if (strlen($url) > 2000) {
        $fouten[] = 'De link mag maximaal 2000 tekens zijn.';
    }

    // Afbeelding: upload heeft voorrang op de link
    $afbeelding = $url ?: null;
    $upload = $_FILES['afbeelding'] ?? null;

    if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
        $mime = $upload['error'] === UPLOAD_ERR_OK ? mime_content_type($upload['tmp_name']) : '';
        if (!isset($toegestaan[$mime]) || $upload['size'] > 2 * 1024 * 1024) {
            $fouten[] = 'Upload een JPG, PNG, WEBP of GIF van maximaal 2 MB.';
        }
    } elseif ($url !== '' && !preg_match('#^https?://#i', $url)) {
        $fouten[] = 'Vul een geldige link in (begint met http:// of https://).';
    }

    // Dubbele game (zelfde naam en releasedatum)
    if (!$fouten) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM games WHERE naam = ? AND releasedatum = ?');
        $stmt->execute([$naam, $releasedatum]);
        if ($stmt->fetchColumn() > 0) {
            $fouten[] = 'Deze game (zelfde naam en releasedatum) staat al in de lijst.';
        }
    }

    // Opslaan
    if (!$fouten && $upload && $upload['error'] === UPLOAD_ERR_OK) {
        @mkdir(__DIR__ . '/img/uploads', 0755, true);
        $bestand = 'img/uploads/' . bin2hex(random_bytes(16)) . '.' . $toegestaan[$mime];

        // Alleen opslaan als het bestand echt verplaatst is
        if (move_uploaded_file($upload['tmp_name'], __DIR__ . '/' . $bestand)) {
            $afbeelding = $bestand;
        } else {
            $fouten[] = 'De afbeelding kon niet worden opgeslagen. Probeer het opnieuw.';
        }
    }

    if (!$fouten) {
        $stmt = $pdo->prepare(
            'INSERT INTO games (naam, afbeelding_url, platform, genre, releasedatum, status, rating, notitie, aangeraden_door)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$naam, $afbeelding, $platform, $genre ?: null, $releasedatum, $status, $rating ?: null, $notities ?: null, $aangeraden_door ?: null]);

        header('Location: games.php');
        exit;
    }
}

$paginaTitel = 'Game toevoegen';
$actief = 'games';
require __DIR__ . '/includes/header.php';
?>

<div class="title-row">
    <h1>Game toevoegen</h1>
    <a class="btn" href="games.php">&larr; Terug naar overzicht</a>
</div>

<?php if ($fouten): ?>
    <div class="melding melding-fout">
        <ul>
            <?php foreach ($fouten as $fout): ?>
                <li><?= e($fout) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="formulier">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

    <div class="veld">
        <label for="naam">Naam *</label>
        <input type="text" id="naam" name="naam" value="<?= e($naam) ?>">
    </div>

    <div class="veld">
        <label for="platform">Platform *</label>
        <select id="platform" name="platform">
            <option value="">-- Kies een platform --</option>
            <?php foreach ($platformen as $p): ?>
                <option value="<?= e($p) ?>" <?= $platform === $p ? 'selected' : '' ?>><?= e($p) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="veld">
        <span class="veld-titel">Genre</span>
        <details class="multiselect" id="genre-kiezer">
            <summary>
                <?php
                // In de balk tonen welke genres gekozen zijn, of "-- Kies genres --"
                if (count($gekozenGenres) > 0) {
                    echo htmlspecialchars(implode(', ', $gekozenGenres));
                } else {
                    echo "-- Kies genres --";
                }
                ?>
            </summary>
            <div class="opties">
                <?php foreach ($genres as $g) { ?>
                    <label>
                        <input type="checkbox" name="genre[]" value="<?php echo $g; ?>"
                            <?php if (in_array($g, $gekozenGenres)) { echo "checked"; } ?>>
                        <?php echo $g; ?>
                    </label>
                <?php } ?>
            </div>
        </details>
    </div>

    <div class="veld">
        <label for="releasedatum">Releasedatum *</label>
        <input type="date" id="releasedatum" name="releasedatum" value="<?= e($releasedatum) ?>" min="<?= $minJaar ?>-01-01" max="<?= $maxJaar ?>-12-31">
    </div>

    <div class="veld">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="">-- Kies een status --</option>
            <?php foreach ($statussen as $s): ?>
                <option <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="veld">
        <label for="rating">Rating (1 t/m 5)</label>
        <select id="rating" name="rating">
            <option value="">Geen rating</option>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option <?= $rating == $i ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="veld">
        <label for="afbeelding">Afbeelding uploaden (max 2 MB)</label>
        <input type="file" id="afbeelding" name="afbeelding" accept="image/*">

        <label for="afbeelding_url">Of een link naar een afbeelding</label>
        <input type="url" id="afbeelding_url" name="afbeelding_url" placeholder="https://..." value="<?= e($url) ?>">
    </div>

    <div class="veld veld-notities">
        <label for="notities">Notities</label>
        <textarea id="notities" name="notities" rows="4"><?= e($notities) ?></textarea>
    </div>

    <div class="veld">
        <label for="aangeraden_door">Aangeraden door</label>
        <input type="text" id="aangeraden_door" name="aangeraden_door" value="<?= e($aangeraden_door) ?>">
    </div>

    <a class="btn" href="games.php">Annuleren</a>
    <button type="submit" class="btn btn-primary">Game opslaan</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>