<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

// Possiamo anche forzare i tipi per essere più precisi (float)
function calcolaPrezzoIvato(float $prezzoNetto): float {
    // Calcolo il 22% aggiungendolo (oppure moltiplicando per 1.22)
    $totale = $prezzoNetto * 1.22;
    return $totale;
}

$prezzoFinale = calcolaPrezzoIvato(100);
echo "Prezzo ivato: " . $prezzoFinale . " euro";
?>
