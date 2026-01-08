<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

$canzoni = ["Bohemian Rhapsody", "Stairway to Heaven", "Hotel California"];

// Indici: 0, 1, 2. Quindi prima = 0, terza = 2.
echo "Prima: " . $canzoni[0] . "<br>";
echo "Terza: " . $canzoni[2] . "<br>";

// Aggiungo la quarta
$canzoni[] = "Imagine";

echo "<pre>";
print_r($canzoni);
echo "</pre>";
?>
