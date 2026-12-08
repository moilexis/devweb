<?php
include ("functions/Connexion.php");
include ("functions/Deconnexion.php");
$connexion=connecter("localhost","root","");
$base="student";
$table="users";
$bd=mysqli_select_db($connexion,$base);
if ($bd){
    $sql = "SELECt * FROM $table";
    $result = mysqli_query($connexion,$sql);
    while ($row=mysqli_fetch_assoc($result)){
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
}
deconnecter($connexion);
?>