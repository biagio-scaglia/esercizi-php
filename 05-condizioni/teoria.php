<?php
/**
 * CAPITOLO 05: Condizioni (IF, ELSE, SWITCH)
 * 
 * Biagio qui. Oggi prendiamo decisioni.
 * Il codice non è una linea retta, è pieno di bivi.
 * 
 * 1. IF ... ELSE
 * La struttura base. Se succede questo, fai X, altrimenti fai Y.
 */

$ora = 20;

if ($ora < 12) {
    echo "Buongiorno!";
} elseif ($ora < 18) {
    echo "Buon pomeriggio!";
} else {
    echo "Buonasera!";
}
// Nota: elseif si scrive TUTTO ATTACCATO in PHP (anche se 'else if' staccato funziona, ma è meglio attaccato per purezza).

/**
 * 2. L'OPERATORE TERNARIO (?)
 * Questo è per i pigri (o per chi vuole codice pulito).
 * È un if-else scritto su una riga sola.
 * 
 * Sintassi: condizione ? se_vero : se_falso;
 */
$isMaggiorenne = true;
//                  Condizione      ?   Se vero   :   Se falso
$messaggio = $isMaggiorenne ? "Birra" : "Succo";
echo "<br>Bevo: " . $messaggio;

/**
 * 3. SWITCH
 * Quando hai TANTE condizioni sulla STESSA variabile.
 * Esempio classico: il menu.
 */
$scelta = "Pizza";

switch ($scelta) {
    case "Pizza":
        echo "<br>Ottima scelta, classica.";
        break; // IMPORTANTE: se non metti break, esegue anche i casi sotto! (Fall-through)
    
    case "Sushi":
        echo "<br>Ah, serata orientale.";
        break;
        
    default:
        echo "<br>Non so cosa sia, ma buon appetito.";
}

/**
 * 4. IL NULL COALESCING OPERATOR (??) - PHP 7+
 * Una chicca. Controlla se una variabile esiste ed è diversa da null, altrimenti usa un default.
 */
// $nomeUtente = $_GET['user'] ?? "Ospite";
// Questo dice: se $_GET['user'] c'è, usalo. Altrimenti "Ospite".
?>
