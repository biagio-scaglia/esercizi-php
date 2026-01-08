<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

$lista = ["Pane", "Latte", "Uova", "Biscotti"];

echo "<ul>"; // Apro la lista

foreach ($lista as $prodotto) {
    echo "<li>$prodotto</li>"; // Stampo l'elemento
}

echo "</ul>"; // Chiudo la lista

/**
 * Biagio fa notare:
 * Vedete come il codice HTML è "pulito"? 
 * Abbiamo generato 4 righe di HTML con 3 righe di PHP.
 * Immaginate se la lista avesse 1000 prodotti!
 */
?>
