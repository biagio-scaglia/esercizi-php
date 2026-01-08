<?php
/**
 * SOLUZIONE ESERCIZIO 1 (Pagina B)
 */

session_start();

if (isset($_SESSION['utente'])) {
    echo "Ciao " . $_SESSION['utente'] . "! Benvenuto.";
} else {
    echo "Non so chi sei. Devi fare il login prima.";
}
?>
