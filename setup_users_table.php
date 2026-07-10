<?php
require_once 'database34.php';

try {
    // Maak de users tabel aan (als deze niet al bestaat)
    $sql = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
    ";
    
    $pdo->exec($sql);
    echo "✓ Users tabel is succesvol aangemaakt!";
    echo "<br><a href='register.php'>Ga naar register.php</a>";
    
} catch (PDOException $e) {
    echo "Fout bij aanmaken tabel: " . $e->getMessage();
}
?>
