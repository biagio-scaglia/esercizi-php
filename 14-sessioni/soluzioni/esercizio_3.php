<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

// setcookie deve essere chiamato PRIMA di qualsiasi output HTML (come header())
setcookie("lingua", "italiano", time() + 60, "/");

echo "Cookie impostato. Ricarica la pagina per vederlo.<br>";

if (isset($_COOKIE['lingua'])) {
    echo "La tua lingua preferita è: " . $_COOKIE['lingua'];
} else {
    echo "Nessun cookie trovato (ancora).";
}
?>
