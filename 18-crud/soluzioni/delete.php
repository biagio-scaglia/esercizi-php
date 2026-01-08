<?php
require 'connessione.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM utenti WHERE id = ?");
    $stmt->execute([$id]);
    echo "Utente eliminato. <a href='read.php'>Torna indietro</a>";
} else {
    echo "ID non fornito.";
}
?>
