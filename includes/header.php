<?php
// Sessie nodig om te zien of je bent ingelogd (sommige pagina's laden conn.php niet)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$ingelogd = isset($_SESSION['user_id']);
?>
<head>
    <link rel="icon" type="image/png" href="img/gamesparklogo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($paginaTitel) ?> - GameSpark</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style/style.css?v=<?php echo filemtime(__DIR__ . '/../style/style.css'); ?>">
</head>
    <header class="site-header">
        <div class="wrap header-inner">
            <nav id="menu">
                <a href="index.php"<?= $actief === 'home' ? ' class="active"' : '' ?>>Home</a>
                <a href="games.php"<?= $actief === 'games' ? ' class="active"' : '' ?>>Games</a>
                <a href="over-ons.php"<?= $actief === 'over-ons' ? ' class="active"' : '' ?>>Over ons</a>
                <?php if ($ingelogd) { ?>
                    <a class="menu-account" href="app/Http/Controllers/logoutController.php"><span class="account-rondje"></span><?= htmlspecialchars($_SESSION['username'] ?? '') ?> &middot; Uitloggen</a>
                <?php } else { ?>
                    <a class="menu-account" href="login.php"><span class="account-rondje"></span>Inloggen</a>
                <?php } ?>
            </nav>
            <a class="brand" href="index.php"><img class="logo" src="img/gamesparklogo.png" alt="GameSpark logo"><span class="brand-naam">GameSpark</span></a>
            <?php if ($ingelogd) { ?>
                <!-- Ingelogd: naam + uitlogknop rechtsboven -->
                <div class="account-ingelogd">
                    <span class="account-rondje"></span>
                    <span class="account-naam"><?= htmlspecialchars($_SESSION['username'] ?? '') ?></span>
                    <a class="btn btn-small" href="app/Http/Controllers/logoutController.php">Uitloggen</a>
                </div>
            <?php } else { ?>
                <a class="account" href="login.php" aria-label="Inloggen"></a>
            <?php } ?>
            <button class="hamburger" id="hamburger" type="button" aria-label="Menu openen">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>
    <main class="wrap">
