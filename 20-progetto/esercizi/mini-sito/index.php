<?php
// 1. Carico configurazioni e funzioni
require_once 'config.php';
require_once 'includes/functions.php';

// 2. Logica della pagina (es. recupero dati dal DB, ma per ora facciamo finta)
$utente = "Visitatore";

// 3. Mostro la Vista (HTML)
include 'templates/header.php';
?>

<h2>Benvenuto!</h2>
<p>Oggi è il: <?php echo dataOggi(); ?></p>
<p>Ciao, <?php echo salutaUtente($utente); ?>. Questa è la struttura di base.</p>

<?php
include 'templates/footer.php';
?>
