<?php
/**
 * SOLUZIONE ESERCIZIO 2
 */

if (isset($_FILES['documento'])) {
    
    $fileTmp = $_FILES['documento']['tmp_name'];
    $nomeFile = $_FILES['documento']['name'];
    
    // Assicurati che la cartella 'uploads' esista!
    $destinazione = "uploads/" . $nomeFile;
    
    // Sposto il file dalla temp directory alla mia directory
    if (move_uploaded_file($fileTmp, $destinazione)) {
        echo "File caricato con successo: $nomeFile";
    } else {
        echo "Errore nel caricamento.";
    }
    
} else {
    echo "Nessun file inviato.";
}
?>
