<?php
/**
 * CAPITOLO 16: Leggere e Scrivere File
 * 
 * Biagio qui. A volte il database è troppo, e basta un semplice file di testo.
 * PHP gestisce i file in modo egregio.
 * 
 * ESISTONO DUE MODI:
 * 
 * 1. MODO CLASSICO (C Style)
 * fopen() -> apre
 * fwrite() -> scrive
 * fclose() -> chiude
 * (Un po' macchinoso, ma potente se dovete leggere riga per riga file giganti).
 * 
 * 2. MODO MODERNO (Biagio Approves)
 * file_put_contents() -> Crea e scrive tutto in un colpo.
 * file_get_contents() -> Legge tutto in un colpo.
 * 
 * PERMESSI:
 * Ricordate che PHP deve avere il permesso di scrivere nella cartella.
 * Su Windows (XAMPP) di solito funziona tutto. Su Linux/Mac a volte servono chmod.
 */

// Esempio scrittura rapida
// file_put_contents("ciao.txt", "Salve a tutti!");
?>
