<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Connexion</title>
</head>
<body>


<?php

echo "<form class='login-form' action='login.php' method='POST'>
    <label class='login-label' for='username'> Pseudo </label>
    <input class='login-input' type='text' name='username' placeholder='Entrer votre pseudo' id='username'>
    
    <label class='login-label' for='password'> Mots de passe </label>
    <input class='login-input' type='password' name='password' placeholder='Entrer votre mots de passe' id='password'>
    
    <input class='login-submit' type='submit' name='submit' value='Valider'>

";
if (isset($_GET["error"])) {
    switch ($_GET["error"]) {
        case "0":
            echo "<p>Y'a rien !!!!!</p>";
            break;
        case "1":
            echo "<p>Donnée pas trouver dans la BDD</p>";
            break;
        case "2":
            echo "<p>Remplir les identifiants !</p>";
            break;
        case "3":
            echo "<p>Triche pas</p>";
            break;
        case "4":
            echo "<p>IP différent !</p>";
            break;
    }
}

?>

</body>
</html>




