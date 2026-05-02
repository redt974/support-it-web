<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $service = $_POST['service'] ?? '';
    $debut = $_POST['date-debut'] ?? '';
    $fin = $_POST['date-fin'] ?? '';
    $type = $_POST['type-conge'] ?? '';
    $motif = $_POST['motif'] ?? '';

    if (!$nom || !$prenom || !$service || !$debut || !$fin || !$type || !$motif) {
        die("Champs manquants");
    }

    // Exemple : sauvegarde dans fichier
    $ligne = "$nom;$prenom;$service;$debut;$fin;$type;$motif\n";
    file_put_contents("../public/rh/conges.txt", $ligne, FILE_APPEND);

    header("Location: demande-conges.php?success=1");
    exit;
}
?>