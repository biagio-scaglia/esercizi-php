<?php
$emailSalvata = "biagio@example.com";
?>

<!DOCTYPE html>
<html>
<body>

    <form>
        <label>Email:</label>
        <!-- Ecco la magia: echo dentro value -->
        <input type="email" name="email" value="<?php echo $emailSalvata; ?>">
    </form>

</body>
</html>
