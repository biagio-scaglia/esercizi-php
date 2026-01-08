<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

$studenti = [
    [
        "nome" => "Luca",
        "voto" => 8
    ],
    [
        "nome" => "Marco",
        "voto" => 5
    ],
    [
        "nome" => "Anna",
        "voto" => 9
    ]
];

// $studente qui è un array associativo, non più una stringa semplice!
foreach ($studenti as $studente) {
    echo $studente["nome"] . " ha preso " . $studente["voto"] . "<br>";
}

/**
 * Biagio consiglia:
 * Imparate bene questo concetto. I dati dal database arrivano quasi sempre così:
 * una lista di righe, dove ogni riga è un array associativo coi nomi delle colonne.
 */
?>
