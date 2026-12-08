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
//Create database users;
//use users ;
//CREATE TABLE student (id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,login VARCHAR(60) UNIQUE NOT NULL,mdp CHAR(60) NOT NULL);

//INSERT INTO student (login, mdp) VALUES
//('lucas.martin', SHA1('azerty123')),
//('emma.bernard', SHA1('soleil2026')),
//('hugo.dubois', SHA1('motdepasse')),
//('chloe.thomas', SHA1('admin1234')),
//('nathan.robert', SHA1('secret99'));



?>

</body>
</html>

