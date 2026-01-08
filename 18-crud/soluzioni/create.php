<?php
require 'connessione.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Criptiamo la password, sempre!

    // PREPARED STATEMENT (Il segreto della sicurezza)
    $sql = "INSERT INTO utenti (nome, email, password) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$nome, $email, $pass])) {
        echo "Utente creato con successo! <a href='read.php'>Vedi lista</a>";
    } else {
        echo "Errore nella creazione.";
    }
}
?>

<h2>Crea Utente</h2>
<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Crea</button>
</form>
