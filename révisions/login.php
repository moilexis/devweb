<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(empty($_POST["username"]) || empty($_POST["password"])) {
        header("Location: index.php?error=0");
        exit;
    }


    if(isset($_POST["username"]) && isset($_POST["password"])) {
        $username = $_POST["username"];
        $mdp = SHA1($_POST["password"]);

        $connexion = mysqli_connect("localhost", "root", "");

        $database = "users";
        $table = "student";

        $ok = mysqli_select_db($connexion, $database);

        $sql = "SELECT * from $table WHERE login = ? and mdp = ?";
        $req_prepare = mysqli_prepare($connexion, $sql);
        $ok = mysqli_stmt_bind_param($req_prepare,"ss", $username, $mdp);
        $ok = mysqli_stmt_execute($req_prepare);
        $result = mysqli_stmt_get_result($req_prepare);

        if (mysqli_num_rows($result) > 0) {
            session_start();
            $_SESSION["login"] = $username;
            $_SESSION["id"] = $_SERVER["REMOTE_ADDR"];
            $_SESSION["date"] = date("Y-m-d H:i:s");
            header("location: page1.php");
            exit;
        }
        else {
            header("location: index.php?error=1");
            exit;
        }

    }
    else {
        header("location: index.php?error=2");
        exit;
    }
}

else {
    header("location: index.php?error=3");
    exit;
}
