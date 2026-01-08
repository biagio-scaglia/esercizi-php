<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

$prodotto = [
    "titolo" => "iPhone 15",
    "prezzo" => 999,
    "disponibile" => true
];

echo "Il prodotto " . $prodotto["titolo"] . " costa " . $prodotto["prezzo"] . " euro.<br>";

// Bonus
if ($prodotto["disponibile"]) {
    echo "Disponibile subito!";
} else {
    echo "Esaurito.";
}
?>
