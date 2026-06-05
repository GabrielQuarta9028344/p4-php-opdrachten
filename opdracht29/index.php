<?php
// Database verbinding
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "p3_app";

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

// Haal alle items op
$stmt = $conn->prepare("SELECT * FROM id");
$stmt->execute();
$items = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Items</title>
</head>
<body>

<h1>Items</h1>

<ul>
<?php foreach ($items as $item): ?>
    <li>
        <?php echo $item['id']; ?> - 
        <?php echo htmlspecialchars($item['titel']); ?> 
        <a href="delete.php?id=<?php echo $item['id']; ?>" onclick="return confirm('Zeker weten?');">Verwijderen</a>
    </li>
<?php endforeach; ?>
</ul>

</body>
</html>
