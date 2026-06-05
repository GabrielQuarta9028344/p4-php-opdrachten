<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "p3_app";

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);


$id = 1;

echo "<h1>DELETE Query</h1>";
echo "<p>Verwijder ID: " . $id . "</p>";


$stmt = $conn->prepare("DELETE FROM id WHERE id = ?");
$stmt->execute([$id]);


$deleted = $stmt->rowCount();

if ($deleted > 0) {
    echo "<p>Succes! " . $deleted . " rij(en) verwijderd.</p>";
} else {
    echo "<p>Geen rijen verwijderd.</p>";
}


$stmt = $conn->prepare("SELECT * FROM id WHERE id = ?");
$stmt->execute([$id]);
$result = $stmt->fetch();

if ($result) {
    echo "<p>Record bestaat nog.</p>";
} else {
    echo "<p>Record is weg!</p>";
}

$conn = null;
?>
