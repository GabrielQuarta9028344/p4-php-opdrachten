<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>POST Formulier Test</title>
</head>
<body>
    <h1>POST Formulier Test</h1>
    
    <!-- Formulier met POST methode -->
    <form method="POST">
        <label for="titel">Titel:</label>
        <input type="text" name="titel" id="titel" required>
        <button type="submit">Verzenden</button>
    </form>

    <hr>

    <h2>Verzonden Data:</h2>
    
    <?php
    
    echo "<h3>Inhoud van \$_POST:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    if (!empty($_POST['titel'])) {
        echo "<h3>Waarde van titel:</h3>";
        echo "<p><strong>" . htmlspecialchars($_POST['titel']) . "</strong></p>";
    } else {
        echo "<p><em>Nog geen data verzonden.</em></p>";
    }
    ?>

    <hr>

    <h2>📚 Uitleg:</h2>
    <ul>
        <li><strong>Waarom zie je de data niet in de URL bij POST?</strong>
            <ul>
                <li>Bij POST wordt de data in de request body verzonden, niet in de URL</li>
                <li>GET voegt data toe aan de URL als querystring (?titel=waarde)</li>
                <li>POST is veiliger voor gevoelige data (wachtwoorden, etc.)</li>
            </ul>
        </li>
        <li><strong>Wie verwerkt deze data?</strong>
            <ul>
                <li>De webserver (Apache via WAMP) ontvangt de POST request</li>
                <li>PHP verwerkt de data en maakt deze beschikbaar via de superglobal <code>$_POST</code></li>
                <li>Dezelfde pagina (post-test.php) verwerkt en weergeeft de data</li>
            </ul>
        </li>
    </ul>

</body>
</html>
