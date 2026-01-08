<?php
/**
 * CAPITOLO 08: Funzioni
 * 
 * Biagio qui. Oggi impariamo a non ripeterci (DRY: Don't Repeat Yourself).
 * Una funzione è un blocco di codice con un nome, che potete richiamare quando volete.
 * 
 * 1. DEFINIRE UNA FUNZIONE
 */

function saluta() {
    echo "Ciao a tutti!<br>";
}

// 2. CHIAMARE UNA FUNZIONE
saluta(); // Stampa "Ciao a tutti!"
saluta(); // Lo ristampa. Posso chiamarla quante volte voglio.

/**
 * 3. ARGOMENTI (Input)
 * Le funzioni possono prendere dati in ingresso.
 */
function salutaPersona($nome) {
    echo "Ciao caro $nome.<br>";
}

salutaPersona("Luigi");
salutaPersona("Mario");

/**
 * 4. RETURN (Output)
 * Spesso una funzione non deve stampare, ma calcolare qualcosa e RESTITUIRLO.
 */
function somma($a, $b) {
    return $a + $b; // Restituisce il valore, NON stampa nulla.
}

$risultato = somma(5, 10); // $risultato ora vale 15.
echo "La somma è: $risultato<br>";

/**
 * 5. TYPE HINTING (PHP Moderno)
 * In PHP 8+ è buona norma dire che tipo di dati ci aspettiamo e cosa restituiamo.
 * Sintassi: function nome(Tipo $arg): TipoRitorno
 */
function moltiplica(int $num1, int $num2): int {
    return $num1 * $num2;
}

echo moltiplica(3, 4); // 12
// echo moltiplica("ciao", 4); // Errore fatale! "ciao" non è un numero intero.

/**
 * 6. ARGOMENTI OPZIONALI (Default value)
 */
function ordinaPizza($gusto = "Margherita") {
    echo "Hai ordinato una pizza $gusto.<br>";
}

ordinaPizza("Diavola"); // Hai ordinato una pizza Diavola.
ordinaPizza(); // Hai ordinato una pizza Margherita (usa il default).

?>
