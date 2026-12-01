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
                <a class="menu-account" href="account.php"><span class="account-rondje"></span>Account</a>
            </nav>
            <a class="brand" href="index.php"><img class="logo" src="img/gamesparklogo.png" alt="GameSpark logo"><span class="brand-naam">GameSpark</span></a>
            <a class="account" href="account.php" aria-label="Account"></a>
            <button class="hamburger" id="hamburger" type="button" aria-label="Menu openen">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>
    <main class="wrap">
