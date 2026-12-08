<?php
    require_once("../../fragments/entete_echec.html");
    require_once("../../fonctions/tp - echec fonction.php");
?>
    <form action="" method="POST">
        <label for="nombreColonnes">Nombre de colonnes : </label>
        <input type="number" name="nombreColonnes" id="nombreColonnes" min="4" max="20" required>
        <br> <br>
        <label for="nombreLignes">Nombre de lignes : </label>
        <input type="number" name="nombreLignes" id="nombreLignes" min="4" max="20" required>
        <br> <br>
        <label for="color1">couleur1 : </label>
        <input type="color" name="color1" id="color1">
        <label for="color2">couleur2 : </label>
        <input type="color" name="color2" id="color2">
        <br>
        <input type="submit" name="OK" value="OK">

    </form>
<?php
    if (isset($_POST['OK'])) {
        damier($_POST['nombreColonnes'], $_POST['nombreLignes'], $_POST['color1'], $_POST['color2']);
    }
?>

<?PHP
include("../../fragments/footer_general.html");
?>