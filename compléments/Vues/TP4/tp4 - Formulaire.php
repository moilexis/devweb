<?php
    include_once("../../fragments/entete_formulaire.html");

    echo "<form action='../../Controleur/tp4%20-%20action.php' method='post'>
    <label for='login'>Login</label>
    <input type='text' name='login' id='login' placeholder='Login'>
    <label for='mdp'>Mot de passe</label>
    <input type='password' name='mdp' id='mdp' placeholder='Mot de passe'>
    <input type='submit' name='connexion' value='Connexion'>
    </form>";

    if(isset($_GET["erreur"])){
        if($_GET["erreur"] == 1){
            echo("Erreur : mot de passe incorrect");
        }
        if($_GET["erreur"] == 2){
            echo("Erreur : login ou mot de passe incorrect");
        }
    }

    include_once("../../fragments/footer_general.html");
?>