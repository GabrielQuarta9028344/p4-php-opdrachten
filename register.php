<?php
require_once 'database34.php';

$message = '';
$error = '';

// Verwerk POST-request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lees formulierdata uit
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validatie
    if (empty($username) || empty($password)) {
        $error = 'Gebruikersnaam en wachtwoord zijn verplicht.';
    } elseif (strlen($username) < 3) {
        $error = 'Gebruikersnaam moet minimaal 3 tekens bevatten.';
    } elseif (strlen($password) < 6) {
        $error = 'Wachtwoord moet minimaal 6 tekens bevatten.';
    } else {
        // Controleer of gebruikersnaam al bestaat
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'Gebruikersnaam is al in gebruik.';
        } else {
            // Hash het wachtwoord
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Sla gebruiker op met prepared statement
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");

            try {
                $stmt->execute([$username, $hashed_password]);
                $message = 'Registratie succesvol! Je account is aangemaakt.';
                // Maak velden leeg na succesvolle registratie
                $username = '';
            } catch (PDOException $e) {
                $error = 'Er ging iets mis. Probeer opnieuw.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <h1>Registreren</h1>

    <?php if ($message): ?>
        <div class="message success">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="message error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="username">Gebruikersnaam:</label>
            <input type="text" id="username" name="username" 
                   value="<?= htmlspecialchars($username ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Wachtwoord:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Registreer</button>
    </form>

    <p><a href="login34.php">Al een account? Log hier in</a></p>
</body>
</html>
