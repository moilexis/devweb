<?php
	function display($a) {
		echo "<pre>";
		print_r($a);
		echo "</pre>";
	}

	function dump($a) {
		echo "<pre>";
		var_dump($a);
		echo "</pre>";
	}

	function moyenne($tab) {
		$somme = 0;
		foreach ($tab as $val) {
			$somme += $val;
		}
		$moyenne = $somme / count($tab);
		return $moyenne;
	}
	
	function moyenne_ponderee($tabValeur, $tabEffectif) {
		$sommeValeur = 0;
		$sommeEffectif = 0;
		for($i = 0 ; $i < count($tabValeur) ; $i++) {
			$sommeValeur += $tabValeur[$i] * $tabEffectif[$i];
			$sommeEffectif += $tabEffectif[$i];
		}
		$moyenne = $sommeValeur / $sommeEffectif;
		return $moyenne;
	}
	
	function variance($tab) {
		$tabCarre = array();
		for ($i = 0 ; $i < count($tab) ; $i++) {
			$tabCarre[$i] = $tab[$i] ** 2;
		}
		return moyenne($tabCarre) - (moyenne($tab) ** 2);
	}

	//à faire fonctions stats
	//weighted.variance = function(x, n) {
  	//	return(weighted.mean((x^2), n)-(weighted.mean(x, n)^2))
	//}
?>