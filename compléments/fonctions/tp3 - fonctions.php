<?php
    function in ($x, $file) {
        $fp=fopen($file,"r");
        while ($data=fgetcsv($fp,1024,",")) {
            if ($data[0]==$x) {
                fclose($fp);
                return true;
            }
        }
        fclose($fp);
        return false;
    }

    function correct ($mdp, $login, $file) {
        $fp=fopen($file,"r");
        while ($data=fgetcsv($fp,1024,",")) {
            if ($data[0]==$login && $data[1]==md5($mdp)) {
                fclose($fp);
                return true;
            }
        }
        fclose($fp);
        return false;
    }
