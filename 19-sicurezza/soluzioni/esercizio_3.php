<?php
/**
 * SOLUZIONE ESERCIZIO 3
 * 
 * Risposta: La B è quella sicura.
 * 
 * Perché?
 * La A concatena direttamente l'input utente. Se l'utente scrive "1 OR 1=1",
 * la query diventa "SELECT * FROM utenti WHERE id = 1 OR 1=1", che restituisce TUTTI gli utenti (disastro!).
 * 
 * La B usa un segnaposto (?). Il database tratterà l'input dell'utente SOLO come un valore,
 * mai come un comando SQL eseguibile.
 */
?>
