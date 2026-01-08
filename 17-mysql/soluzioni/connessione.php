<?php
/**
 * SOLUZIONE ESERCIZIO 1
 */

// Configurazione
$host = 'localhost';
$db   = 'corso_php';
$user = 'root';
$pass = ''; // Su XAMPP è vuota, su MAMP è 'root'
$charset = 'utf8mb4';

// Data Source Name
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opzioni per PDO (molto utili)
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lancia eccezioni se c'è errore
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Restituisce array associativi
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa statement nativi reali
];

try {
     // Creazione connessione
     $pdo = new PDO($dsn, $user, $pass, $options);
     echo "Connessione al database riuscita!";
     
} catch (\PDOException $e) {
     // Gestione errore (in produzione non stampare MAI $e->getMessage() a video!)
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
     // echo "Errore di connessione: " . $e->getMessage();
}
?>
