<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

echo "--- PROVA CON INCLUDE ---<br>";
include 'file_fantasma.php'; // Warning, ma prosegue
echo "Sono ancora vivo? SI (dopo include)<br>";

echo "<br>--- PROVA CON REQUIRE ---<br>";
require 'file_fantasma.php'; // Fatal Error
echo "Sono ancora vivo? NO (questo non lo vedrai mai con require)";

?>
