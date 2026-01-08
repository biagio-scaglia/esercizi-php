<?php
// Copia della connessione per usare i file di questo capitolo in autonomia
$dsn = "mysql:host=localhost;dbname=corso_php;charset=utf8mb4";
$user = "root";
$pass = ""; // o "root"
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Connessione fallita: " . $e->getMessage());
}
?>
