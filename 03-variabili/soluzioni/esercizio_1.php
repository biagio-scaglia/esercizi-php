<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

$nome = "Biagio";
$eta = 35; // Sono giovane dentro
$temperatura = 24.5;

// Metodo concatenazione
echo "Mi chiamo " . $nome . ", ho " . $eta . " anni e oggi ci sono " . $temperatura . " gradi.<br>";

// Metodo interpolazione (doppi apici) - Molto più pulito!
echo "Mi chiamo $nome, ho $eta anni e oggi ci sono $temperatura gradi.";

?>
