<?php
    function damier($ncolonnes = 8, $nlignes = 8, $couleur1 = "#000000", $couleur2 = "#FFFFFF") {
        echo "<table>";
        for ($ligne=0; $ligne<$nlignes; $ligne++) {
            echo "<tr>";
            for ($colonne=0; $colonne<$ncolonnes; $colonne++) {
                echo "<td style='background-color:".(($ligne + $colonne) % 2 == 0 ? $couleur1 : $couleur2 )."'></td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
