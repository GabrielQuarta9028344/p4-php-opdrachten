<?php
require_once 'database34.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($username) && empty($email) && empty($password)) {
        $error = 'Alle velden zijn verplicht.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ongeldig e-mailadres.';
    } elseif (strlen($password) < 8) {
        $error = 'Wachtwoord moet minimaal 8 tekens bevatten.';
    } elseif ($password !== $password_confirm) {
        $error = 'Wachtwoorden komen niet overeen.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
if ($stmt->fetch()) {
            $error = 'Gebruikersnaam of e-mail is al in gebruik.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password, created_at) 
                VALUES (?, ?, ?, NOW())
            ");

            try {
                $stmt->execute([$username, $email, $hashed_password]);
                $message = 'Registratie succesvol! Je kunt nu inloggen.';
            } catch (PDOException $e) {
                $error = 'Er ging iets mis bij het opslaan. Probeer opnieuw.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registreren</title>
</head>
<body>
    <h1>Registreren</h1>

    <?php if ($message): ?>
        <p style="color: green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Gebruikersnaam:</label><br>
        <input type="text" name="username" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Wachtwoord (min. 8 tekens):</label><br>
        <input type="password" name="password" required><br><br>

        <label>Wachtwoord bevestigen:</label><br>
        <input type="password" name="password_confirm" required><br><br>

        <button type="submit">Registreer</button>
    </form>

    <p>Heb je al een account? <a href="login.php">Log hier in</a></p>
</body>
</html>