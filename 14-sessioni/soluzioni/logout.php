<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

session_start();
session_unset();   // Rimuove le variabili $_SESSION
session_destroy(); // Distrugge l'ID di sessione

echo "Ti sei disconnesso con successo.";
?>
