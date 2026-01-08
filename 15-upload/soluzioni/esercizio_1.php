<!DOCTYPE html>
<html>
<body>
    <!-- Ricordatevi multipart/form-data !! -->
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <label>Scegli file:</label>
        <input type="file" name="documento">
        <br><br>
        <button type="submit">Carica</button>
    </form>
</body>
</html>
