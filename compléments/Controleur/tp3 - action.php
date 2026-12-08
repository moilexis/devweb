<?php
    include("../fonctions/tp3 - fonctions.php");

    if(isset($_POST["login"], $_POST["mdp"])){
        $login = $_POST["login"];
        $mdp = $_POST["mdp"];
        if($login == "admin" && correct($mdp, $login, "../public/data/users.csv")){
            session_start();
            $_SESSION["login"] = $login;
            $_SESSION["mdp"] = $mdp;
            header("Location: ../Vues/TP3/tp3 - admin.php");
        }
        elseif (in($login, "../public/data/users.csv")){
            if (correct($mdp, $login, "../public/data/users.csv")){
                session_start();
                $_SESSION["login"] = $login;
                $_SESSION["mdp"] = $mdp;
                header("Location: ../Vues/TP3/tp3 - users.php");
            }
            else {
                header("Location: ../Vues/TP3/tp3%20-%20Formulaire.php?erreur=1");
            }
        }
        else {
            header("Location: ../Vues/TP3/tp3%20-%20Formulaire.php?erreur=2");
        }
    }
