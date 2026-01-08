<?php
/**
 * CAPITOLO 14: Sessioni e Cookie
 * 
 * Biagio qui. Come fa Facebook a ricordarsi chi sei quando cambi pagina?
 * HTTP è "stateless" (senza memoria). Ad ogni richiesta si dimentica tutto.
 * 
 * Per risolvere, usiamo:
 * 
 * 1. SESSIONI (Lato Server)
 * - I dati stanno sul server.
 * - All'utente viene dato solo un ID univoco (PHPSESSID).
 * - Sicuro per salvare login, carrello spesa, ecc.
 * - Si distruggono quando chiudi il browser (di solito).
 * 
 * SINTASSI:
 * session_start(); // OBBLIGATORIO alla prima riga di OGNI pagina che usa sessioni.
 * $_SESSION['chiave'] = 'valore';
 * 
 * 2. COOKIE (Lato Client)
 * - I dati stanno nel browser dell'utente.
 * - Si può impostare una scadenza (es. "ricordami per 30 giorni").
 * - Meno sicuro (l'utente può modificarli).
 * 
 * SINTASSI:
 * setcookie(name, value, expire, path);
 */

// Esempio Cookie (Scadenza tra 1 ora)
// setcookie("colore_preferito", "blu", time() + 3600, "/");

?>
