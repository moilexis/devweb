<?php
session_start();

if (isset($_SESSION['id']) && $_SESSION['id'] != $_SERVER["REMOTE_ADDR"]){
    session_destroy();
    header("location: index.php?error=4");
    exit;
}

if (isset($_SESSION['login'])){
    $login = $_SESSION['login'];
    echo "<!DOCTYPE html>
    <html lang='fr'>
    <head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Bienvenue</title>
    </head>
    <body>";
    echo "<h1>Bienvenue " . htmlspecialchars($login) . "</h1>";
    echo "<a href='logout.php'>Déconnexion</a>";
    echo "</body>
    </html>";
}

else {
    header("location: index.php?error=3");
    exit;
}
