<?php

include ("functions/Connexion.php");
include ("functions/Deconnexion.php");

$connexion=connecter("localhost","root","");
$base="student";
$table="users";
$bd=mysqli_select_db($connexion,$base);
if ($bd){
    // requête préparée
    $sql = "SELECT * FROM $table WHERE id > ?";
    $id=2;
    $req_prepare=mysqli_prepare($connexion,$sql);
    // $ok liaison bind des paramètres avec la requête SQL
    $ok=mysqli_stmt_bind_param($req_prepare,'i',$id);
    $ok=mysqli_stmt_execute($req_prepare);
    $result=mysqli_stmt_get_result($req_prepare);
    while ($row=mysqli_fetch_assoc($result)){
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
}
?>