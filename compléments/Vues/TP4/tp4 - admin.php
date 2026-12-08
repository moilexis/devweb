<?php
    include_once("../../fragments/entete_generale.html");
include_once("../../fonctions/tp4 - fonctions.php");

    session_start();
    if(isset($_SESSION["login"])){
        $login = $_SESSION["login"];
        $mdp = $_SESSION["mdp"];
        $connexion = connecter("localhost","root","");
        $base = "student";
        $table = "users";
        if ($login == "admin" and correct($mdp, $login, $connexion, $base, $table)){
            echo "<h1> Bonjour ".$_SESSION["login"]."</h1>";
            echo "<p><a href='../../Controleur/tp4%20-%20logout.php'> Deconnexion </a></p>";
        }
        else {
            header("Location: ../Vues/TP4/tp4%20-%20Formulaire.php?erreur=2");
        }
    }
    else {
        header("Location: ../Vues/TP4/tp4%20-%20Formulaire.php?erreur=2");
    }

    include_once("../../fragments/footer_general.html");
?>
