<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

$messaggio = "Caro diario, oggi Biagio mi ha spiegato come creare file.\nChe emozione.";

// Scrivo (se il file esiste lo sovrascrive, se non esiste lo crea)
file_put_contents("diario.txt", $messaggio);

echo "Diario aggiornato. Controlla la cartella!";
?>
