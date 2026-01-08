<?php
/**
 * CAPITOLO 15: Caricare File
 * 
 * Biagio qui. Oggi facciamo muovere file dal computer dell'utente al nostro server.
 * 
 * 1. IL FORM
 * Deve avere DUE cose fondamentali:
 * - method="POST"
 * - enctype="multipart/form-data" (Non dimenticatelo mai, o non funziona nulla!)
 * 
 * 2. L'ARRAY $_FILES
 * Non troverete il file in $_POST, ma in $_FILES.
 * $_FILES['nome_campo']['name'] -> Nome originale
 * $_FILES['nome_campo']['tmp_name'] -> Dove PHP lo ha messo temporaneamente
 * $_FILES['nome_campo']['size'] -> Dimensione
 * $_FILES['nome_campo']['error'] -> Eventuali errori
 * 
 * 3. SPOSTARE IL FILE
 * Il file caricato finisce in una cartella temporanea e viene CANCELLATO alla fine dello script.
 * Se volete tenerlo, dovete SPOSTARLO subito con:
 * move_uploaded_file($da_dove, $a_dove);
 */
?>
