<?php
function deconnecter($connexion){
    if ($connexion){
        $ok=@mysqli_close($connexion);
        if ($ok){
            echo "<p> Déconexion réussie</p>";
        } else {
            echo "<p>Erreur lors de la déconnexion</p>";
        }
    } else {
        echo "<p>Connexion n'est pas ouverte</p>";
    }
}
?>