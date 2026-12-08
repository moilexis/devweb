<?php
    include_once("../../fragments/entete_generale.html");

    setcookie("page", "vous venez de la page 0");
    if(isset($_COOKIE["page"])){
        echo "<p>le cookie page est : <b>".$_COOKIE["page"]."</b></p>";
        setcookie("page", "vous venez de la page 0");
    }

    echo "<h1> Vous êtes sur la page 0 </h1>";
    echo "<p><a href='tp3%20-%20Page%201.php'> Vers la Page 1 </a></p>'";
    echo "<p><a href='tp3%20-%20Page%202.php'> Vers la Page 2 </a></p>'";
    include_once("../../fragments/footer_general.html");
?>