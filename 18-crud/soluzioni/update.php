<?php
require 'connessione.php';

$id = $_GET['id'] ?? null;
if (!$id) die("ID mancante");

// 1. Recupero i dati attuali dell'utente
$stmt = $pdo->prepare("SELECT * FROM utenti WHERE id = ?");
$stmt->execute([$id]);
$utente = $stmt->fetch();

if (!$utente) die("Utente non trovato");

// 2. Gestisco il salvataggio se il form viene inviato
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    
    // Non aggiorniamo la password qui per semplicità
    $sql = "UPDATE utenti SET nome = ?, email = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $email, $id]);
    
    echo "Utente aggiornato! <a href='read.php'>Torna alla lista</a>";
    // Aggiorno la variabile locale per vederla nel form
    $utente['nome'] = $nome;
    $utente['email'] = $email;
}
?>

<h2>Modifica Utente</h2>
<form method="POST">
    Nome: <input type="text" name="nome" value="<?= htmlspecialchars($utente['nome']) ?>"><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($utente['email']) ?>"><br>
    <button type="submit">Salva Modifiche</button>
</form>
