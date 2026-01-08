<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

function contaVisite() {
    static $visite = 0; // Questa riga viene eseguita SOLO la prima volta!
    $visite++;
    echo "Visita numero: $visite<br>";
}

contaVisite(); // 1
contaVisite(); // 2
contaVisite(); // 3

?>
