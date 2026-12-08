<?php
    include_once("../../fragments/entete_generale.html");

    setcookie("page", "vous venez de la page 1");
    if(isset($_COOKIE["page"])){
        echo "<p>le cookie page est : <b>".$_COOKIE["page"]."</b></p>";
        setcookie("page", "vous venez de la page 1");
    }

    echo "<h1> Vous êtes sur la page 1 </h1>";
    echo "<p><a href='tp3%20-%20Page%200.php'> Vers la Page 0 </a></p>'";
    echo "<p><a href='tp3%20-%20Page%202.php'> Vers la Page 2 </a></p>'";
    include_once("../../fragments/footer_general.html");
?>