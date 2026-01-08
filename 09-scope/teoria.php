<?php
/**
 * CAPITOLO 09: Scope (Visibilità)
 * 
 * Biagio qui. Oggi parliamo di "privacy" delle variabili.
 * Lo scope determina dove una variabile è visibile e dove no.
 * 
 * 1. SCOPE GLOBALE
 * Le variabili dichiarate fuori dalle funzioni sono GLOBALI.
 */
$nome = "Biagio"; // Globale

function saluta() {
    // 2. SCOPE LOCALE
    // Qui dentro NON vedo $nome!
    // Se provo a fare echo $nome, PHP mi darà un Warning: Undefined variable.
    
    // Per vederla ho due modi:
    
    // MODO A: Usare la keyword 'global' (Sconsigliato, ma esiste)
    global $nome;
    echo "Ciao $nome (usando global)<br>";
    
    // MODO B: Passarla come argomento (Consigliato, vedi capitolo precedente)
}

saluta();

/**
 * 3. VARIABILI STATICHE
 * Normalmente, quando una funzione finisce, le sue variabili locali muoiono.
 * Se volete che una variabile locale si RICORDI il suo valore per la prossima volta, usate 'static'.
 */
function contatore() {
    static $x = 0; // Viene inizializzata solo la prima volta
    $x++;
    echo "Conteggio: $x<br>";
}

contatore(); // 1
contatore(); // 2
contatore(); // 3

/**
 * 4. SUPERGLOBAL
 * Sono variabili speciali di PHP che si vedono OVUNQUE, anche dentro le funzioni senza 'global'.
 * Esempi: $_GET, $_POST, $_SESSION, $_SERVER.
 * Le vedremo nei prossimi capitoli.
 */
?>
