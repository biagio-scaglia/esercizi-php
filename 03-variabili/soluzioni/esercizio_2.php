<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

$num1 = 10;
$num2 = "20";

// Somma matematica (+)
$somma = $num1 + $num2; 
echo "Somma: " . $somma; // Risultato: 30
// PHP ha convertito "20" in 20 automaticamente.

echo "<br>";

// Concatenazione stringhe (.)
$unione = $num1 . $num2;
echo "Unione: " . $unione; // Risultato: 1020
// PHP ha convertito 10 in "10" e li ha appiccicati.

/**
 * Morale:
 * + serve SOLO per i numeri.
 * . serve SOLO per le stringhe.
 * Ogni operatore forza il tipo di dato che vuole lui.
 */
?>
