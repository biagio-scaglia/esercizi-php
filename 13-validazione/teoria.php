<?php
/**
 * CAPITOLO 13: La Validazione dei Dati
 * 
 * Biagio vi svela la Regola #1 del Web Developer:
 * MAI, MAI, MAI fidarsi dell'utente.
 * "Never Trust User Input".
 * 
 * Gli utenti possono:
 * - Scrivere testo dove vuoi un numero.
 * - Inserire codice malevolo (XSS).
 * - Dimenticarsi i campi.
 * 
 * COSA USARE:
 * 1. empty($var): Controlla se è vuoto (o 0, o false, o null).
 * 2. is_numeric($var): Controlla se è un numero.
 * 3. filter_var($var, FILTER_VALIDATE_...): Potentissimo!
 *    Esempio: filter_var($email, FILTER_VALIDATE_EMAIL).
 * 4. htmlspecialchars($var): Trasforma caratteri speciali in entità HTML.
 *    Fondamentale per stampare a video input utente senza rischiare che il browser esegua codice (XSS).
 */
?>
