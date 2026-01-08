<?php
require 'connessione.php';

// Leggo tutti gli utenti
// Uso query() semplice perché qui non ci sono parametri utente, quindi è sicuro.
$stmt = $pdo->query("SELECT * FROM utenti");
$utenti = $stmt->fetchAll();
?>

<h2>Lista Utenti</h2>
<a href="create.php">Aggiungi Nuovo</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Azioni</th>
    </tr>
    <?php foreach ($utenti as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['nome']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td>
            <!-- Link per Edit e Delete, passando l'ID via GET -->
            <a href="update.php?id=<?= $u['id'] ?>">Modifica</a> | 
            <a href="delete.php?id=<?= $u['id'] ?>" onclick="return confirm('Sicuro?')">Elimina</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
