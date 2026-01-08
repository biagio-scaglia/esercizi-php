<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

// Metodo classico con isset()
if (isset($_GET['nome'])) {
    echo "Ciao " . $_GET['nome'] . "!";
} else {
    echo "Ciao Sconosciuto!";
}

// Metodo moderno (Null Coalescing Operator - spiegato nel cap. 5)
// $nome = $_GET['nome'] ?? "Sconosciuto";
// echo "Ciao $nome!";
?>
