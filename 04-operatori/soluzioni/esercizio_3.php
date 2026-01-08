<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

$anni = 20;
$haTessera = false;

// Per entrare deve avere > 18 anni AND (&&) avere la tessera
$puoEntrare = ($anni >= 18) && ($haTessera == true);
// Nota: $haTessera == true si può scrivere anche solo come $haTessera

echo "Può entrare? ";
var_dump($puoEntrare); // bool(false) perché non ha la tessera.

?>
