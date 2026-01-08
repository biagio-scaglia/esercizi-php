<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

$messaggio = "Segreto";

function rivelaSegreto() {
    // Questo genererà un Warning su PHP moderni: "Undefined variable $messaggio"
    echo $messaggio; 
}

rivelaSegreto(); // Risultato: Errore o stringa vuota.

/**
 * Biagio spiega:
 * È fatto apposta per evitare conflitti. Immaginate se usate una variabile $i in un ciclo fuori, 
 * e poi chiamate una funzione che usa $i dentro un altro ciclo. 
 * Se lo scope non fosse separato, sarebbe un disastro nucleare!
 */
?>
