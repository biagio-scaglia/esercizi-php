<?php
/**
 * SOLUZIONE ESERCIZIO 3
 */

$risultato = null;

if (isset($_POST['n1']) && isset($_POST['n2'])) {
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $op = $_POST['operazione'];
    
    if ($op == "somma") {
        $risultato = $n1 + $n2;
    } elseif ($op == "moltiplicazione") {
        $risultato = $n1 * $n2;
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <form method="POST">
        <input type="number" name="n1" placeholder="Numero 1" required>
        <select name="operazione">
            <option value="somma">Somma (+)</option>
            <option value="moltiplicazione">Moltiplica (x)</option>
        </select>
        <input type="number" name="n2" placeholder="Numero 2" required>
        <button type="submit">Calcola</button>
    </form>

    <?php if ($risultato !== null): ?>
        <h2>Risultato: <?php echo $risultato; ?></h2>
    <?php endif; ?>

</body>
</html>
