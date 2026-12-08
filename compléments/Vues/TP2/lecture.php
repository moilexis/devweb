<?php
    include_once("../../fragments/entete_generale.html");

    $file="../../public/data/fichier.txt";
    $fp=fopen($file,"r");
    while(!feof($fp)) {
        $data = fgets($fp);
        echo $data;
        echo "<br>";
    }
    fclose($fp);

    $fp=fopen($file,"r");
    $data=fread($fp,filesize($file));
    echo $data;
    fclose($fp);

    $fp=fopen($file,"append");
    $texte="bye bye bye\n";
    fputs($fp,$texte);
    fclose($fp);
    echo "<br>";
    echo "<br>";
?>
<?php
    $file="../../public/data/data.csv";
    $fp=fopen($file,"r");
    echo "<table>";
    echo "<tr>";
    $data=fgetcsv($fp,1024,",");
    foreach($data as $ligne){
        echo "<th>".$ligne."</th>";
    }
    echo "</tr>";

    while($data=fgetcsv($fp,1024,",")){
        echo "<tr>";
        foreach($data as $ligne){
            echo "<td>".$ligne."</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    fclose($fp);
?>
