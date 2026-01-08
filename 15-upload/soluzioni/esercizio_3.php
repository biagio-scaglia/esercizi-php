<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

if (isset($_FILES['documento'])) {
    
    $nomeFile = $_FILES['documento']['name'];
    
    // Recupero l'estensione (es. "foto.jpg" -> "jpg")
    $estensione = strtolower(pathinfo($nomeFile, PATHINFO_EXTENSION));
    
    $estensioniPermesse = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (in_array($estensione, $estensioniPermesse)) {
        // Procedo con upload...
        $destinazione = "uploads/" . $nomeFile;
        move_uploaded_file($_FILES['documento']['tmp_name'], $destinazione);
        echo "Immagine caricata!";
    } else {
        echo "Errore: Solo immagini (jpg, png, gif) sono permesse.";
    }
}
?>
