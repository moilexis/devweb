<?php
    include_once("../../fragments/entete_generale.html");
    include_once("../../fonctions/tp3 - fonctions.php");

    session_start();
    if(isset($_SESSION["login"])){
        $login = $_SESSION["login"];
        $mdp = $_SESSION["mdp"];
        if (correct($mdp, $login, "../../public/data/users.csv")) {
            echo "<h1> Bonjour ".$_SESSION["login"]."</h1>";
            echo "<p><a href='../../Controleur/tp3%20-%20logout.php'> Deconnexion </a></p>";
        }
        else {
            header("Location: ../Vues/TP3/tp3%20-%20Formulaire.php?erreur=2");
        }
    }
    else {
        header("Location: ../Vues/TP3/tp3%20-%20Formulaire.php?erreur=2");
    }

include_once("../../fragments/footer_general.html");
?>