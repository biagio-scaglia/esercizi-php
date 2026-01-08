<?php
/**
 * CAPITOLO 19: Sicurezza Base
 * 
 * Biagio qui. La sicurezza non è un plugin, è un modo di pensare.
 * 
 * I 3 MOSTRI SACRI DA EVITARE:
 * 
 * 1. XSS (Cross-Site Scripting)
 * L'attaccante inserisce JS malevolo nel tuo sito perché tu stampi l'input senza pulirlo.
 * SOLUZIONE: htmlspecialchars($stringa, ENT_QUOTES, 'UTF-8').
 * 
 * 2. SQL INJECTION
 * L'attaccante manipola la query SQL.
 * SOLUZIONE: usare SEMPRE Prepared Statements (vedi cap. 17-18).
 * 
 * 3. PASSWORD IN CHIARO
 * Mai salvare password leggibili. E nemmeno in MD5 (troppo facile da decifrare oggi).
 * SOLUZIONE: password_hash() per creare, password_verify() per controllare.
 */

// Esempio Hashing
$pass = "segreto123";
$hash = password_hash($pass, PASSWORD_DEFAULT);
// $hash sarà una stringa lunga tipo $2y$10$.... diversa ogni volta!
?>
