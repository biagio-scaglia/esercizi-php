<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

// Controllo se ho ricevuto dati POST
if (isset($_POST['password'])) {
    
    // Verifico la password
    if ($_POST['password'] === "segreto") {
        echo "<h1>ACCESS GRANTED</h1>";
        echo "<p>Benvenuto nell'area riservata.</p>";
    } else {
        echo "<h1>ACCESS DENIED</h1>";
        echo "<p>Password errata. Riprova.</p>";
        // Mostro di nuovo il form per permettere di riprovare
        // (Copio il form qui sotto o includo il file, per semplicità qui non lo rimetto ma sarebbe buona norma)
        echo '<a href="esercizio_2.php">Riprova</a>';
    }
    
} else {
    // Niente dati inviati? Mostro il form pulito.
?>
    <!DOCTYPE html>
    <html>
    <body>
        <form method="POST" action="">
            <label>Inserisci Password:</label>
            <input type="password" name="password">
            <button type="submit">Entra</button>
        </form>
    </body>
    </html>
<?php
}
?>
