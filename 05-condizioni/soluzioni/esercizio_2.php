<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

$voto = 85;

if ($voto < 60) {
    echo "Bocciato";
} elseif ($voto <= 70) {
    echo "Sufficiente";
} elseif ($voto <= 80) {
    echo "Buono";
} elseif ($voto <= 90) {
    echo "Distinto";
} else {
    echo "Eccellente";
}

/**
 * Nota di Biagio:
 * Avete visto come ho scritto le condizioni?
 * Se entro nel primo if, esco.
 * Se arrivo al primo elseif, so già che $voto non è < 60, quindi non serve scrivere ($voto >= 60 && $voto <= 70).
 * Basta scrivere ($voto <= 70). Risparmiate codice!
 */
?>
