<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

$nuovaNota = "\nPS: Ho anche fatto merenda con pane e nutella.";

// FILE_APPEND è la chiave magica qui
file_put_contents("diario.txt", $nuovaNota, FILE_APPEND);

echo "Nota aggiunta in coda.";
?>
