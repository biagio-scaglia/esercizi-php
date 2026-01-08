<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

// Metodo 1: Esterno apici singoli
// Qui devo scappare l'apostrofo di L'albero
echo 'L\'albero ha detto: "Sono un pino".'; 

echo "\n"; // Vado a capo (funziona solo in riga di comando o se guardi il sorgente)

// Metodo 2: Esterno apici doppi
// Qui devo scappare le virgolette del discorso diretto
echo "L'albero ha detto: \"Sono un pino\".";

/**
 * Biagio spiega:
 * Vedete come cambia?
 * - Se uso ', devo mettere \ davanti a '. Le " sono sicure.
 * - Se uso ", devo mettere \ davanti a ". L' ' è sicuro.
 * Scegliete quello che vi incasina di meno la vita caso per caso!
 */
?>
