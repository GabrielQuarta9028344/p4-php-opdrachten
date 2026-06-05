<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "p3_app";

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

$titel = "Nieuwe titel";
$id = 1;

echo "<h1>UPDATE Query</h1>";
echo "<p>Update ID: " . $id . " naar titel: " . $titel . "</p>";


$stmt = $conn->prepare("UPDATE id SET titel = ? WHERE id = ?");
$stmt->execute([$titel, $id]);


$updated = $stmt->rowCount();

if ($updated > 0) {
    echo "<p>Succes! " . $updated . " rij(en) bijgewerkt.</p>";
} else {
    echo "<p>Geen rijen bijgewerkt.</p>";
}


$stmt = $conn->prepare("SELECT * FROM id WHERE id = ?");
$stmt->execute([$id]);
$result = $stmt->fetch();

if ($result) {
    echo "<p>Bijgewerkte data:</p>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";
} else {
    echo "<p>Record niet gevonden.</p>";
}

$conn = null;
?>
