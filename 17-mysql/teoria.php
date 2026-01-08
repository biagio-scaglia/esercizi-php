<?php
/**
 * CAPITOLO 17: Il Database (MySQL e PDO)
 * 
 * Biagio qui. Addio file di testo, benvenuti nel mondo dei grandi.
 * I dati seri si salvano in un Database (DB). Noi useremo MySQL (o MariaDB).
 * 
 * Per collegarsi da PHP, useremo PDO (PHP Data Objects).
 * Perché PDO e non mysqli?
 * 1. Supporta 12 database diversi (se domani passate a PostgreSQL, cambiate una riga).
 * 2. È orientato agli oggetti.
 * 3. È più sicuro di default coi prepared statements.
 * 
 * LA STRINGA DI CONNESSIONE (DSN)
 * È tipo l'indirizzo di casa del database.
 * "mysql:host=localhost;dbname=corso_php;charset=utf8mb4"
 * 
 * TRY-CATCH
 * Collegarsi al DB è un'operazione rischiosa (potrebbe essere spento).
 * Bisogna SEMPRE avvolgerla in un blocco try-catch per gestire gli errori in modo elegante.
 */
?>
