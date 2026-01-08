<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

if (isset($_POST['messaggio'])) {
    $input_sporco = $_POST['messaggio'];
    
    // Pulisco l'input
    $input_pulito = htmlspecialchars($input_sporco);
    
    echo "<h3>Hai scritto:</h3>";
    echo $input_pulito; 
    
    // Se non avessi usato htmlspecialchars, il tag <h1> sarebbe diventato un titolo vero 
    // e lo script sarebbe stato eseguito!
}
?>

<form method="POST">
    <textarea name="messaggio" placeholder="Scrivi codice HTML qui..."></textarea>
    <button type="submit">Invia</button>
</form>
