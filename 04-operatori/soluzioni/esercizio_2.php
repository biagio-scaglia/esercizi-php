<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

$passwordSalvata = 12345;
$passwordUtente = "12345";

echo "Sono uguali (==)? ";
var_dump($passwordSalvata == $passwordUtente); // bool(true)

echo "<br>Sono identici (===)? ";
var_dump($passwordSalvata === $passwordUtente); // bool(false)

/**
 * Risposta Bonus:
 * Userei === (anzi, userei password_verify() nella realtà, ma per ora ===).
 * Se mi aspetto un numero, voglio che sia un numero. 
 * Anche se in PHP, sui form web, arriva quasi tutto come stringa, 
 * quindi spesso ci tocca convertire o usare == con parsimonia.
 */
?>
