<?php
// Qui mettiamo le funzioni riutilizzabili

function salutaUtente($nome) {
    return htmlspecialchars($nome);
}

function dataOggi() {
    return date("d/m/Y");
}
?>
