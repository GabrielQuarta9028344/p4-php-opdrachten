<?php
// Check of 'id' bestaat in de URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    echo "Geselecteerd item: " . $id;
} else {
    echo "Geen ID opgegeven.":
}
?>
