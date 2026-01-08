<?php
/**
 * SOLUZIONE ESERCIZIO 1 (Pagina A)
 */

session_start(); // La primissima cosa!

$_SESSION['utente'] = "Mario";

echo "Ho salvato Mario in sessione.";
echo '<br><a href="pagina_riservata.php">Vai alla pagina riservata</a>';
?>
