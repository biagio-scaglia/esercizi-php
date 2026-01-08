<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

function descriviAnimale($animale, $zampe = 4) {
    echo "Il $animale ha $zampe zampe.<br>";
}

descriviAnimale("Cane"); // Usa il default (4)
descriviAnimale("Ragno", 8); // Sovrascrive il default con 8
descriviAnimale("Uomo", 2); // Poverino, ne ha solo 2

?>
