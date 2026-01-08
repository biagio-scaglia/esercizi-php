<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    
    // filter_var restituisce l'email se vera, o false se non valida
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color:green'>Email valida: $email</p>";
    } else {
        echo "<p style='color:red'>Errore: L'indirizzo '$email' non sembra valido.</p>";
    }
}
?>

<form method="POST">
    Email: <input type="text" name="email">
    <button type="submit">Controlla</button>
</form>
