<?php
    // 1. Verbinding (laadt ook de config met $base_url en start de sessie)
    require_once __DIR__ . '/../../../config/conn.php';

    // data ophalen uit POST request en vars van maken
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if(strlen($username) < 1 || strlen($password) < 1) {
        header("Location: " .$base_url. "/login.php?msg=Vul je gebruikersnaam en wachtwoord in");
        exit();
    }

    // het 5 stappenplan van de database data ophalen op basis van username
    // 2. Query
    $query = "
        SELECT *
        FROM users
        WHERE username = :username
";

    // 3. Prepare
    $statement = $pdo->prepare($query);

    // 4. Execute
    $statement->execute([
        "username" => $username
]);

    // 5. Fetch
    $user = $statement->fetch();

    // kijken of er een user is, zo nee stuur terug naar inlog formulier
    if ($statement->rowCount() < 1) {
        header("Location: " .$base_url. "/login.php?msg=Onjuiste Inloggegevens");
        exit();
    }

    // om te checken of username & wachtwoord goed zijn
    if (!password_verify($password, $user['password'])) {
    // wachtwoord is fout
        header("Location: " .$base_url. "/login.php?msg=Onjuiste Inloggegevens");
        exit();
    }
    // if goed -> inloggen (session) en doorsturen naar beveiligen pagina
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header("Location: " .$base_url. "/games.php");
    exit();
