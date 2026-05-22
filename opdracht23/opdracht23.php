<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "p3_app";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "Connected successfully";
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}


// ID uit URL halen
$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM id WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}


if (!$id): ?>
    <p>Geen ID opgegeven.</p>

<?php elseif (!$item): ?>
    <p>Item met ID <?= $id ?> niet gevonden.</p>

<?php else: ?>
    <h2><?= htmlspecialchars($item['titel']) ?></h2>
    <p><?= htmlspecialchars($item['jaartal']) ?></p>
<?php endif; ?>