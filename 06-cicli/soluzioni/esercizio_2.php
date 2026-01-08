<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

$dado = 0; // Inizializzo a 0 per entrare nel ciclo sicuramente (se la condizione è != 6)

// Metodo 1: while classico
echo "--- Inizio Lanci ---<br>";
while ($dado != 6) {
    $dado = rand(1, 6);
    echo "È uscito: $dado<br>";
}
echo "Finalmente un 6!";


// Metodo 2: do-while (forse più adatto qui)
/*
do {
    $dado = rand(1, 6);
    echo "È uscito: $dado<br>";
} while ($dado != 6);
*/
?>
