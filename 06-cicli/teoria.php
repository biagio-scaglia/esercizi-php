<?php
/**
 * CAPITOLO 06: Cicli (Loop)
 * 
 * Siete stanchi di copiare e incollare codice? Biagio ha la soluzione.
 * I cicli servono a ripetere un'azione TANTE volte.
 * 
 * 1. WHILE (Finché)
 * Ripete finché la condizione è vera.
 * Attenzione ai cicli infiniti! Se non aggiornate la condizione, il server esplode (o quasi).
 */
$contatore = 1;
while ($contatore <= 3) {
    echo "While giro numero: $contatore<br>";
    $contatore++; // FONDAMENTALE: incrementare!
}

/**
 * 2. DO-WHILE
 * Come il while, ma esegue il codice ALMENO UNA VOLTA, poi controlla.
 */
$i = 100;
do {
    echo "Do-While eseguito anche se i è $i<br>";
} while ($i < 10); // La condizione è falsa subito, ma una volta stampa.

/**
 * 3. FOR (Il classico)
 * Tutto in una riga: (inizializzazione; condizione; incremento).
 * Perfetto quando sai ESATTAMENTE quante volte vuoi ciclare.
 */
for ($j = 0; $j < 3; $j++) {
    echo "For giro numero: $j<br>";
}

/**
 * 4. FOREACH (Il Re degli array)
 * Questo è specifico per le liste (array). Lo userete tantissimo.
 * "Per ogni elemento della lista, chiamalo $elemento e fai..."
 */
$nomi = ["Anna", "Luca", "Marco"]; // Un array semplice (ne parliamo meglio nel prossimo capitolo)

foreach ($nomi as $nome) {
    echo "Ciao $nome!<br>";
}

/**
 * 5. BREAK e CONTINUE
 * - break: esce subito dal ciclo. "Basta, me ne vado".
 * - continue: salta questo giro e passa al prossimo. "Passo, tocca al prossimo".
 */
?>
