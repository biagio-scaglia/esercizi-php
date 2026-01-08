<?php
/**
 * CAPITOLO 12: GET e POST
 * 
 * Biagio qui. Dati in arrivo!
 * Quando inviate un form (o cliccate un link), i dati viaggiano dal browser al server.
 * Ci sono due modi principali per viaggiare:
 * 
 * 1. $_GET
 * I dati viaggiano NELL'URL.
 * Esempio: pagina.php?nome=Mario&eta=30
 * - Pro: Si possono salvare nei preferiti, condividere il link.
 * - Contro: Visibili a tutti, limite di lunghezza, MAI usare per password.
 * - Uso: Ricerche, filtri, paginazione.
 * 
 * 2. $_POST
 * I dati viaggiano nascosti nel CORPO della richiesta HTTP.
 * - Pro: Più sicuro (non si vede nell'URL), nessun limite di lunghezza.
 * - Contro: Non puoi condividere il link col risultato (se ricarichi, il browser chiede conferma invio moduli).
 * - Uso: Login, Registrazione, Salvataggio dati.
 * 
 * 3. COME SI LEGGONO?
 * PHP crea automaticamente due ARRAY ASSOCIATIVI superglobali:
 * $_GET['chiave']
 * $_POST['chiave']
 * 
 * Consiglio di Biagio:
 * Prima di leggere, controllate SEMPRE se il dato esiste con isset() o empty().
 * Altrimenti PHP vi sgrida (Undefined array key).
 */

// Esempio lettura GET
// Se apro teoria.php?saluto=Ciao
$saluto = $_GET['saluto'] ?? "Nessun saluto";
echo "Messaggio GET: $saluto";

?>
