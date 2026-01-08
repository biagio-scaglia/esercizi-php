<?php
/**
 * CAPITOLO 10: Include e Require
 * 
 * Biagio qui. Siete stanchi di scrivere sempre lo stesso codice in ogni pagina?
 * (Tipo l'intestazione HTML, il menu, il footer...)
 * 
 * La soluzione è: Modularizzare!
 * Dividiamo il sito in pezzettini e li "incolliamo" dove servono.
 * 
 * 1. INCLUDE
 * Inserisce un file esterno.
 * Se il file NON si trova, PHP dà un WARNING (avviso), ma continua a eseguire il resto della pagina.
 * include 'header.php';
 * 
 * 2. REQUIRE
 * Identico a include, MA...
 * Se il file NON si trova, PHP dà un FATAL ERROR e SI FERMA tutto.
 * require 'config.php'; // Usatelo per cose vitali (connessione DB, funzioni core)
 * 
 * 3. ..._ONCE (include_once, require_once)
 * Se per sbaglio includete lo stesso file due volte, PHP lo incolla due volte (e vi dà errore se ridefinite funzioni).
 * Usando _once, PHP controlla: "L'ho già incluso?" Se sì, non fa nulla.
 */

// Esempio ipotetico:
// include 'menu.php';
// echo "Benvenuti nella home page";
// include 'footer.php';

?>
