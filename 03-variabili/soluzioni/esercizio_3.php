<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

$vittoria = false;

echo "Con echo: " . $vittoria; 
// Risultato: niente! Una stringa vuota. 
// Perché? Perché per PHP false convertito in stringa è "" (nulla).

echo "<br>";

echo "Con var_dump: ";
var_dump($vittoria);
// Risultato: bool(false)
// Ecco perché var_dump è fondamentale per capire cosa sta succedendo davvero.
?>
