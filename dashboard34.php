<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'database34.php';
$stmt = $pdo->prepare("SELECT username, email, created_at, last_login FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Welkom, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>

    <h2>Jouw gegevens:</h2>
    <ul>
        <li>Gebruikersnaam: <?= htmlspecialchars($user['username']) ?></li>
        <li>E-mail: <?= htmlspecialchars($user['email']) ?></li>
        <li>Geregistreerd op: <?= $user['created_at'] ?></li>
        <?php if ($user['last_login']): ?>
            <li>Laatst ingelogd: <?= $user['last_login'] ?></li>
        <?php else: ?>
            <li>Dit is je eerste keer inloggen!</li>
        <?php endif; ?>
    </ul>

    <a href="logout.php">Uitloggen</a>
</body>
</html>