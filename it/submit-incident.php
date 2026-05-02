<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $id      = $_POST['ticket_id'] ?? '';
    $nom     = $_POST['nom'] ?? '';
    $service = $_POST['service'] ?? '';
    $type    = $_POST['type-incident'] ?? '';
    $urgence = $_POST['urgence'] ?? '';
    $desc    = $_POST['description'] ?? '';

    if (!$id || !$nom || !$service || !$type || !$urgence || !$desc) {
        echo "Données reçues : " . json_encode($_POST) . "\n";
        die("Champs manquants");
    }

    $ligne = "$id;$nom;$service;$type;$urgence;$desc\n";
    file_put_contents("../public/it/incidents.txt", $ligne, FILE_APPEND);
    
    header("Location: incident.php?success=1&id=$id");
    exit;
}
?>