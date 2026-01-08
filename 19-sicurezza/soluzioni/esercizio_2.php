<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

$p = "supersegreta";

// 1. Creazione Hash
$hash = password_hash($p, PASSWORD_DEFAULT);
echo "Password originale: $p<br>";
echo "Hash generato: $hash<br><br>";

// 2. Verifica (Simulazione login)
$input_utente = "sbagliata";
if (password_verify($input_utente, $hash)) {
    echo "Login riuscito con '$input_utente' (impossibile)<br>";
} else {
    echo "Login fallito con '$input_utente' (giusto!)<br>";
}

$input_corretto = "supersegreta";
if (password_verify($input_corretto, $hash)) {
    echo "Login riuscito con '$input_corretto' (giusto!)<br>";
}
?>
