<?php
    include_once("../../fonctions/tp4 - fonctions.php");
    mysqli_report(MYSQLI_REPORT_ERROR);
    echo "<h1>PHP / MySQL</h1>";

    echo "<h2>Premier test</h2>";
    $connexion = connecter("localhost","toto","toto");
    deconnecter($connexion);

    echo "<h2>Deuxième test</h2>";
    $connexion = connecter("localhost","root","");
    deconnecter($connexion);

    echo "<h2>Troisième test</h2>";
    $connexion = connecter("localhost","root","");
    $base = "student";
    $table = "users";
    $sql = "SELECT * FROM $table";
    $db = mysqli_select_db($connexion, $base);

    if ($db) {
        $result = mysqli_query($connexion, $sql);
        while ($row = mysqli_fetch_array($result)) {
            echo "<pre>";
            print_r($row);
            echo "</pre>";
        }
    }
    deconnecter($connexion);

    echo "<h2>Quatrième test</h2>";
    $connexion = connecter("localhost","root","");
    $base = "student";
    $table = "users";
    $sql = "SELECT * FROM $table WHERE id > ?"; //requête préparée
    $db = mysqli_select_db($connexion, $base);

    $id = 3;
    if ($db) {
        $requete_preparee = mysqli_prepare($connexion, $sql);
        $ok = mysqli_stmt_bind_param($requete_preparee, 'i', $id); //liaison requête <=> paramète
        $ok = mysqli_stmt_execute($requete_preparee);
        $result = mysqli_stmt_get_result($requete_preparee);
        echo "<pre>";
        print_r($result);
        echo "</pre>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<pre>";
            print_r($row);
            echo "</pre>";
        }
        echo "<h3>Sous test</h3>";
        $id = 2;
        $ok = mysqli_stmt_bind_param($requete_preparee, 'i', $id); //liaison requête <=> paramète
        $ok = mysqli_stmt_execute($requete_preparee);
        $result = mysqli_stmt_get_result($requete_preparee);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<pre>";
            print_r($row);
            echo "</pre>";
        }
    }