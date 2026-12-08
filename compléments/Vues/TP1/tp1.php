<!doctype html>
<html lang="fr">
<head>
	<title> index </title>
	<meta charset="UTF-8">
</head>
<body>
	<h1> Page essai de PHP </h1>

	<h2> Formuaire en GET </h2>
	<form action="" method="get">
	<label for="message"> Message GET: </label>
	<input type="number" name="message" id="message">
	<input type="submit" name="OK" value="OK">

	<h2> Formuaire en POST </h2>
	<form action="" method="post">
	<label for="message"> Message POST: </label>
	<input type="text" name="message" id="message">
	<input type="submit" name="OK" value="OK">

	<?php
		if (isset($_GET["message"])){
			echo "<pre>";
			print_r($_GET);
			echo "</pre>";
		}

		if (isset($_POST["message"])){
			echo "<pre>";
			print_r($_POST);
			echo "</pre>";
		}

        echo md5("admin");
        echo "<br>";
        echo md5("user");
	?>
</body>
</html>