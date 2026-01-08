<?php
/**
 * CAPITOLO 04: Operatori
 * 
 * Ciao a tutti! Oggi Biagio vi spiega come far fare i calcoli a PHP.
 * Gli operatori sono simboli che dicono a PHP di fare qualcosa con le variabili.
 * 
 * 1. ARITMETICI (Matematica delle elementari, più o meno)
 * + (Somma)
 * - (Sottrazione)
 * * (Moltiplicazione)
 * / (Divisione)
 * % (Modulo - il resto della divisione. Esempio: 10 % 3 = 1)
 * ** (Potenza - PHP 5.6+ quindi PHP 8 ce l'ha. Esempio: 2 ** 3 = 8)
 * 
 * 2. ASSEGNAZIONE
 * = (Assegna. $x = 5)
 * += (Aggiungi e assegna. $x += 5 equivale a $x = $x + 5)
 * -=, *=, /= (idem come sopra)
 * 
 * 3. CONFRONTO (Qui si gioca la partita!)
 * == (Uguale VALORE. 5 == "5" è VERO)
 * === (Identico: Uguale VALORE e TIPO. 5 === "5" è FALSO. Usate quasi sempre questo!)
 * != o <> (Diverso valore)
 * !== (Non identico: Diverso valore o tipo)
 * >, <, >=, <= (Maggiore, minore, ecc.)
 * <=> (Spaceship operator. Ritorna -1, 0, o 1. Roba fancy di PHP 7+).
 * 
 * 4. LOGICI (Per combinare le condizioni)
 * && (AND - Entrambi veri)
 * || (OR - Almeno uno vero)
 * ! (NOT - Inverte il risultato. !true diventa false)
 * 
 * 5. INCREMENTO/DECREMENTO
 * $x++ (Post-incremento: usa $x poi incrementa)
 * ++$x (Pre-incremento: incrementa poi usa $x)
 */

$a = 10;
$b = "10";

echo "Confronto lasco (==): ";
var_dump($a == $b); // true

echo "<br>Confronto stretto (===): ";
var_dump($a === $b); // false. Perché int != string.

echo "<br>Modulo 10 % 3 = " . (10 % 3); // 1

?>
