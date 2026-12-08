<?php
    include("../fonctions/tp4 - fonctions.php");

    if(isset($_POST["login"], $_POST["mdp"])){
        $login = $_POST["login"];
        $mdp = $_POST["mdp"];
        $connexion = connecter("localhost","root","");
        $base = "student";
        $table = "users";
        if($login == "admin" && correct($mdp, $login, $connexion, $base, $table)){
            session_start();
            $_SESSION["login"] = $login;
            $_SESSION["mdp"] = $mdp;
            header("Location: ../Vues/TP4/tp4 - admin.php");
        }
        elseif (in($login, $connexion, $base, $table)){
            if (correct($mdp, $login, $connexion, $base, $table)){
                session_start();
                $_SESSION["login"] = $login;
                $_SESSION["mdp"] = $mdp;
                header("Location: ../Vues/TP4/tp4 - users.php");
            }
            else {
                header("Location: ../Vues/TP4/tp4%20-%20Formulaire.php?erreur=1");
            }
        }
        else {
            header("Location: ../Vues/TP4/tp4%20-%20Formulaire.php?erreur=2");
        }
    }
