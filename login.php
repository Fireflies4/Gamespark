<?php
require_once __DIR__ . '/config/conn.php';

$paginaTitel = 'Inloggen';
$actief = 'login';
require __DIR__ . '/includes/header.php';
?>

        <?php if(isset($_GET['msg']))
        {
            echo "<div class='melding-fout'>" . htmlspecialchars($_GET['msg']) . "</div>";
        } ?>

    <form action="<?php echo $base_url; ?>/app/Http/Controllers/loginController.php" method="post" class="formulier formulier-login">

        <label>Gebruikersnaam:</label>
        <input type="text" name="username">
        <label>Wachtwoord:</label>
        <input type="password" name="password">

        <input type="submit" value="login" class="btn btn-primary">

    </form>

<?php require __DIR__ . '/includes/footer.php'; ?>
