<?php
    // 1. Verbinding (laadt ook de config met $base_url en start de sessie)
    require_once __DIR__ . '/../../../config/conn.php';

    // sessie leegmaken en stoppen -> uitgelogd
    $_SESSION = [];
    session_destroy();

    // terug naar het inlog formulier
    header("Location: " .$base_url. "/login.php?msg=Je bent uitgelogd");
    exit();
