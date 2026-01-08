<?php
/**
 * CAPITOLO 02: Sintassi Base e Echo
 * 
 * Eccoci tornati! Qui Biagio.
 * Oggi entriamo nel vivo della sintassi. Non scappate, è facile.
 * 
 * 1. CASE SENSITIVITY (Maiuscole e Minuscole)
 * In PHP, le parole chiave (come if, else, while, echo) NON sono case-sensitive.
 * Quindi 'ECHO' è uguale a 'echo'.
 * MA... le VARIABILI sono case-sensitive!
 * $colore è diverso da $Colore. Occhio, perché questo frega sempre.
 * 
 * 2. ISTRUZIONI
 * Ogni istruzione deve finire con ;
 * Il blocco di codice PHP può essere messo ovunque nel file.
 * 
 * 3. COMMENTI
 * Li state leggendo ora.
 * // per una riga singola
 * # anche questo per una riga singola (stile shell, meno usato)
 * /* per commenti
 *    su più righe 
 */

echo "Ciao Mondo!<br>"; // <br> è HTML, PHP lo stampa come testo, il browser lo interpreta.

// 4. ECHO vs PRINT
// Echo può prendere più argomenti: echo "Ciao", " ", "Mondo";
// Print ne prende solo uno e restituisce sempre 1 (quindi si può usare nelle espressioni).
// Nella vita reale? Userete echo il 99% delle volte. È più veloce e si scrive prima.

// 5. APICI SINGOLI VS DOPPI (' vs ")
// Qui c'è la magia.
// Apici DOPPI ("): PHP controlla se dentro ci sono variabili e le sostituisce col loro valore.
// Apici SINGOLI ('): PHP stampa ESATTAMENTE quello che c'è scritto, senza cercare variabili.
// È più veloce se non dovete interpolare variabili.

echo 'Questo è un testo con apici singoli.<br>';
echo "Questo è un testo con apici doppi.<br>";

// Esempio pratico dell'escape character (backslash \)
echo "Ha detto: \"Ciao Biagio!\""; // Usa \ per stampare le virgolette senza chiudere la stringa.
?>
