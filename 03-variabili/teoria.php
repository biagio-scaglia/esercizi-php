<?php
/**
 * CAPITOLO 03: Variabili e Tipi di Dato
 * 
 * Benvenuti nel magazzino di PHP!
 * Le variabili sono scatole dove mettiamo i nostri dati.
 * 
 * 1. SINTASSI DELLE VARIABILI
 * In PHP iniziano TUTTE con il dollaro ($).
 * Esempio: $nome, $eta, $prezzo.
 * - Non possono iniziare con un numero ($1nome NO, $nome1 SI).
 * - Non possono contenere spazi.
 * - Sono case-sensitive ($Cane è diverso da $ cane).
 * 
 * 2. TIPI DI DATO PRINCIPALI
 * PHP è "debolmente tipizzato". Significa che non dovete dire prima "questa scatola conterrà un numero".
 * PHP lo capisce da solo in base a cosa ci mettete dentro.
 */

$stringa = "Sono un testo";        // String
$intero = 42;                      // Integer (numeri interi)
$float = 3.14;                     // Float (o Double, numeri con virgola)
$booleano = true;                  // Boolean (vero o falso) - occhio, true/false senza virgolette!
$nullo = null;                     // Null (la scatola è vuota)

// 3. COME VEDERE COSA C'È DENTRO?
// echo stampa solo il valore. Ma se voglio sapere anche il TIPO?
// Usiamo var_dump(). È il migliore amico del debugger.

echo "--- Analisi delle variabili ---<br>";
var_dump($stringa);
echo "<br>";
var_dump($intero);
echo "<br>";
var_dump($booleano); 
// Nota: echo di true stampa "1", echo di false non stampa nulla. var_dump ti dice "bool(true)".

// 4. CAMBIO DI TIPO (Type Juggling)
// PHP cambia tipo automaticamente se serve.
$numero = "5"; // per ora è una stringa
$risultato = $numero + 10; // PHP dice: "Ehi, vuoi sommare? Allora '5' diventa 5".
echo "<br>Risultato somma automatica: " . $risultato; // Risultato sarà 15 (Integer)

?>
