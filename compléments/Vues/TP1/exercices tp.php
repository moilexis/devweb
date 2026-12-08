<?php
	include("../../fragments/entete_generale.html");
?>
 	<h1> Exercice TP </h1>

	<h2> TP1 - tableau </h2>

	<h3> Première manière </h3>

	<?php 
		require_once("../../fonctions/tp2 - fonctions.php");
		$caractere = array(1, 2, 3, 4, 5, 6, 7, 8, 9);
		$effectif = array(10, 5, 6, 7, 8, 9, 1, 3, 4);

		echo "<table>";

		echo "<tr>";
		echo "<th scope='row'> Caractère </th>";
		foreach($caractere as $cara) {
			echo "<td>";
			echo $cara;
			echo "</td>";
		}
		echo "</tr>";
		
		echo "<tr>";
		echo "<th scope='row'> Effectif </th>";
		foreach($effectif as $x) {
			echo "<td>";
			echo $x;
			echo "</td>";
		}
		echo "</tr>";
	?>
	
	<h3> Seconde manière </h3>
	
	<table>
		<tr>
			<th scope='row'> Caractère </th>
			<th scope='row'> Effectif </th>
		</tr>
		<?php
			for ($i = 0 ; $i < count($caractere) ; $i++) {
				echo "<tr>";
				echo "<td>";
				echo $caractere[$i];
				echo "</td>";
				echo "<td>";
				echo $effectif[$i];
				echo "</td>";
				echo "</tr>";
			}
		?>
	</table>

	<h2> TP2 - Fonctions </h2>

	<label for="choixFonctions"> Choix de la fonction à effectuer </label>
	<select id="choixFonctions">
		<?php
			$fonctions = array("moyenne" => "Moyenne", "variance" => "Variance", "ecartype" => "Écart-Type");
			foreach($fonctions as $value => $texte) {
				echo "<option value=".$value.">".$texte."</option>";
			}
		?>
	</select>

	
	<form action="" method="get">
	<input type="submit" name="OK" value="OK">

	<?php
		if (isset($_GET["OK"])) {
			// à faire formulaire
			echo "<br>";
			echo "<br>";
			echo variance($caractere);
		}
	?>

<?php
	include("../../fragments/footer_general.html");
?>