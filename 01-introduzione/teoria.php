<?php
/**
 * CAPITOLO 01: Introduzione e Setup
 * 
 * Ciao a tutti, futuri programmatori! Qui è Biagio che vi parla.
 * Benvenuti in questo viaggio nel mondo di PHP.
 * 
 * Oggi partiamo dalle basi basi: cos'è PHP e come facciamo a farlo girare?
 * 
 * 1. COS'È PHP?
 * PHP sta per "PHP: Hypertext Preprocessor". Un acronimo ricorsivo, eh? Roba da nerd veri.
 * In parole povere: è un linguaggio di scripting che gira sul SERVER.
 * 
 * Immaginate il ristorante:
 * - HTML/CSS/JS sono il cameriere e l'arredamento (quello che vedi nel browser).
 * - PHP è il cuoco in cucina (il server) che prepara i piatti (i dati) prima di mandarli fuori.
 * 
 * 2. COME SI SCRIVE?
 * Un file PHP è un normalissimo file di testo con estensione .php
 * Dentro ci puoi mettere anche HTML, ma quando vuoi dire al server "Ehi, esegui questo codice PHP!",
 * devi usare i tag di apertura e chiusura.
 * 
 * Eccone un esempio qui sotto.
 */

// Questo è un tag di apertura. Dice al server: "Inizia a cucinare PHP!"
echo "Ciao! Questo è il mio primo codice PHP che funziona."; 

// "echo" è il comando più semplice: stampa qualcosa a schermo.
// NOTA BENE: ogni istruzione in PHP finisce con un punto e virgola (;). 
// Se ve lo dimenticate, PHP si arrabbia e vi dà errore. È severo ma giusto.

/*
 * 3. COME SI ESEGUE?
 * Non potete aprire un file .php col doppio click come se fosse un'immagine.
 * Vi serve un server web (come Apache o Nginx).
 * 
 * Se siete all'inizio, vi consiglio di installare XAMPP o MAMP.
 * Oppure, se siete più smanettoni e avete PHP installato nel terminale, 
 * potete lanciare questo file scrivendo:
 * php 01-introduzione/teoria.php
 */

// Chiusura del tag PHP. Tutto quello che c'è dopo viene trattato come testo normale o HTML.
?>

Qui sotto sono fuori dai tag PHP, quindi questo testo verrà mostrato così com'è. 
È come se fosse HTML puro.

<?php
// E qui riapro PHP per salutarvi.
echo "\nBuono studio da Biagio!";
?>
