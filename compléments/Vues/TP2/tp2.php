<?php
	include("../../fragments/entete_generale.html");
?>
	<h1> TP2 </h1>

	<h2> Affectation par référence </h2>

	<?php
require_once("../../fonctions/tp2 - fonctions.php")
	?>

	<?php
		$a=5;
		//$b est affecté par référence à $a
		$b=&$a;
		echo "la valeur de \$a est: ".$a;
		echo "<br>";
		echo "la valeur de \$b est: ".$b;
		echo "<br>";
		echo "<br>";
		$a=7;
		echo "la valeur de \$a est: ".$a;
		echo "<br>";
		echo "la valeur de \$b est: ".$b;
		echo "<br>";
		echo "<br>";
		$b=9;
		echo "la valeur de \$a est: ".$a;
		echo "<br>";
		echo "la valeur de \$b est: ".$b;
		echo "<br>";
	?>

	<h2> Opérateur de fusion nulle </h2>

	<?php
		echo "la valeur de $b est: ".($d ?? "rien");
		$d="admin";
		echo "<br>";
		echo "la valeur de $b est: ".($d ?? "rien");
	?>

	<h2> Opérateur d'affectation de fusion nulle </h2>

	<?php
		$g ??= "rien";
		echo "la valeur de \$g est: ".$g;
		echo "<br>";
		echo "<br>";
		$h=1;
		echo "la valeur de \$h est: ".$h;
		echo "<br>";
		$h??="rien";
		echo "la valeur de \$h est: ".$h;
	?>

	<h2> Opérateur ternaire </h2>
	<?php
		$nom="";
		echo "Bonjour: ".($nom=="" ? "inconnu": $nom);
		echo "<br>";
		$nom="jean";
		echo "Bonjour: ".($nom=="" ? "inconnu": $nom);
	?>

	<h2> Les tableaux en php </h2>

	<h3> Tableaux indexés </h3>

	<?php
		$tab=array(1, 4, 5, 7, 2, 8, 9, "coucou");
		for ($i=0 ; $i < count($tab) ; $i++) {
			echo $tab[$i];
			echo "<br>";
		}
		echo "<br>";
		foreach($tab as $val) {
			echo $val;
			echo "<br>";
		}
	?>

	<h3> Tableaux associatif </h3>

	<?php
		$tab=array("lundi"=>1, "mardi"=>2, "mercredi"=>3, "jeudi"=>4, "vendredi"=>5, "samedi"=>6, "dimanche"=>7);
		foreach($tab as $key => $val) {
			echo $key;
			echo " => ";
			echo $val;
			echo "<br>";
		}

		display($tab);
		dump($tab)
	?>
<?php
	include("../../fragments/footer_general.html");
?>