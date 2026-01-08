<?php
/**
 * CAPITOLO 07: Gli Array
 * 
 * Biagio qui. Oggi parliamo della struttura dati più importante di PHP.
 * Un array è una scatola con tanti scompartimenti.
 * 
 * ESISTONO 3 TIPI DI ARRAY:
 * 1. Indicizzati (Numerici)
 * 2. Associativi (Chiave => Valore)
 * 3. Multidimensionali (Scatole dentro scatole)
 * 
 * --- 1. INDICIZZATI ---
 * Gli indici partono SEMPRE da 0.
 */
$citta = ["Milano", "Roma", "Napoli"]; 
// Indici: 0 => Milano, 1 => Roma, 2 => Napoli

echo "La capitale è: " . $citta[1]; // Stampa Roma
echo "<br>";

// Aggiungere un elemento
$citta[] = "Palermo"; // PHP lo mette in fondo (indice 3)

/**
 * --- 2. ASSOCIATIVI ---
 * Qui decidete voi le chiavi. Molto più leggibili.
 */
$persona = [
    "nome" => "Biagio",
    "lavoro" => "Developer",
    "anni" => 35
];

echo "Mi chiamo " . $persona["nome"] . " e faccio il " . $persona["lavoro"];
echo "<br>";

/**
 * --- 3. MULTIDIMENSIONALI ---
 * Array di array.
 */
$classe = [
    ["Mario", "Rossi"], // Elemento 0
    ["Luigi", "Verdi"], // Elemento 1
    ["Peach", "Toadstool"] // Elemento 2
];

echo "Il cognome di Mario è: " . $classe[0][1]; // Accedo allo scomparto 0, poi al sottoscomparto 1

/**
 * DEBUGGARE GLI ARRAY
 * echo $array NON FUNZIONA. Vi stampa solo "Array".
 * Dovete usare print_r() o var_dump().
 */
echo "<pre>"; // <pre> serve a formattare bene l'output HTML
print_r($persona);
echo "</pre>";

?>
