<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "p3_app";

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);


$id = $_GET['id'] ?? null;

if (!$id) {
    echo "Geen ID opgegeven.";
    exit();
}


$stmt = $conn->prepare("DELETE FROM id WHERE id = ?");
$stmt->execute([$id]);


$deleted = $stmt->rowCount();

if ($deleted > 0) {
    echo "Item verwijderd!";
} else {
    echo "Item niet gevonden.";
}


header("Location: index.php");
exit();

?>
