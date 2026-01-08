<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

$messaggio = "";

if (isset($_POST['eta'])) {
    $eta = $_POST['eta'];
    
    // Controlli a cascata (o nested if, ma preferisco uscire prima possibile)
    if (empty($eta)) {
        $messaggio = "Devi scrivere qualcosa!";
    } elseif (!is_numeric($eta)) {
        $messaggio = "Non fare il furbo, scrivi un numero.";
    } else {
        // È un numero, controlliamo il range
        if ($eta < 18) {
            $messaggio = "Troppo giovane.";
        } elseif ($eta > 120) {
            $messaggio = "Complimenti per la longevità, ma non ci credo.";
        } else {
            $messaggio = "Età accettata. Benvenuto.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <form method="POST">
        Età: <input type="text" name="eta">
        <button type="submit">Verifica</button>
    </form>
    
    <h3><?php echo $messaggio; ?></h3>
</body>
</html>
