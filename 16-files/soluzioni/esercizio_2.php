<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

// Controllo se esiste, per evitare warning brutti
if (file_exists("diario.txt")) {
    $contenuto = file_get_contents("diario.txt");
    
    // nl2br trasforma i \n (new line) in <br> HTML
    echo nl2br($contenuto);
} else {
    echo "Il diario non esiste. Hai fatto l'esercizio 1?";
}
?>
