<?php
/**
 * CAPITOLO 18: CRUD (Create, Read, Update, Delete)
 * 
 * CRUD è il pane quotidiano dello sviluppatore.
 * Significa gestire il ciclo di vita dei dati.
 * 
 * 1. CREATE (INSERT): Aggiungere dati.
 *    SQL: INSERT INTO tabella (colonne) VALUES (valori)
 *    PDO: $stmt->execute([$valori]);
 * 
 * 2. READ (SELECT): Leggere dati.
 *    SQL: SELECT * FROM tabella
 *    PDO: $stmt->fetchAll();
 * 
 * 3. UPDATE: Modificare dati esistenti.
 *    SQL: UPDATE tabella SET colonna = valore WHERE id = X
 *    PDO: $stmt->execute([$nuovoVal, $id]);
 * 
 * 4. DELETE: Cancellare dati.
 *    SQL: DELETE FROM tabella WHERE id = X
 *    PDO: $stmt->execute([$id]);
 * 
 * IMPORTANTE: Prepared Statements
 * Non concatenate MAI le variabili dentro la query SQL!
 * USATE I SEGNAPOSTO (?) o (:nome).
 * 
 * Male:  "SELECT * FROM utenti WHERE id = " . $id; // Rischio SQL Injection!
 * Bene:  "SELECT * FROM utenti WHERE id = ?"; // Sicuro.
 */
?>
