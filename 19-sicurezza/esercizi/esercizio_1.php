<?php
/**
 * ESERCIZIO 1: Fix XSS
 * 
 * Obiettivo:
 * Questo script stampa quello che riceve via GET. È vulnerabile!
 * Prova a chiamarlo con ?nome=<script>alert('XSS')</script>
 * 
 * Istruzioni:
 * Correggi il codice usando la funzione di sanificazione corretta.
 */

$nome = $_GET['nome'] ?? 'Ospite';

echo "Ciao, " . $nome; // <--- CORREGGI QUI

?>
