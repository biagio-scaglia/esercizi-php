<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

$nome = $_GET['nome'] ?? 'Ospite';

// htmlspecialchars trasforma < in &lt; rendendolo innocuo
echo "Ciao, " . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');

?>
