<?php
/**
 * CAPITOLO 11: Form HTML + PHP
 * 
 * Biagio qui. Come facciamo a prendere i dati dagli utenti?
 * Tramite i FORM HTML. Questo capitolo è più HTML che PHP, ma è fondamentale.
 * 
 * 1. STRUTTURA BASE
 * <form action="destinazione.php" method="POST">
 *    ... inputs ...
 *    <button type="submit">Invia</button>
 * </form>
 * 
 * 2. ATTRIBUTI CHIAVE
 * - action: A chi spedisco i dati? (Se vuoto, li spedisco alla stessa pagina).
 * - method: COME li spedisco? (GET o POST - vedi prossimo capitolo).
 * - name: IL PIÙ IMPORTANTE! L'attributo 'name' di un input diventa la CHIAVE dell'array in PHP.
 *   <input name="email"> -> diventerà $_POST['email']
 * 
 * 3. INTEGRARE PHP NELL'HTML
 * Possiamo usare PHP per pre-compilare i campi.
 * <input type="text" value="<?php echo $valoreDiDefault; ?>">
 */
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Esempio Form</title>
</head>
<body>
    <h1>Il mio primo form</h1>
    
    <!-- Esempio pratico -->
    <form action="" method="GET">
        <label for="nome">Nome:</label>
        <!-- Notate il name="utente" -->
        <input type="text" id="nome" name="utente" placeholder="Inserisci nome">
        
        <br><br>
        
        <button type="submit">Saluta</button>
    </form>
    
    <p>Nota: Questo form ricarica la pagina. Nel prossimo capitolo vedremo come leggere i dati.</p>
</body>
</html>
