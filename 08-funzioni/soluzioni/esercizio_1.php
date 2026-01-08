<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

function generaBenvenuto($nome) {
    return "Benvenuto sul mio sito, $nome!";
}

// Chiamata
$messaggio = generaBenvenuto("Biagio");
echo $messaggio;

// Oppure direttamente:
// echo generaBenvenuto("Biagio");
?>
