<?php

 session_start();

$persons = $_SESSION['persons'] ?? [];

is_array($persons) ? : $persons = [];

$newName = $_POST['nom'];
$newPrenom = $_POST['prenom'];
$newPoints = $_POST['points'];

$length = count($persons);

$persons[$length + 1] = [
    "nom" => $newName,
    "prenom" => $newPrenom,
    "points" => (int)$newPoints
];

$_SESSION['persons'] = $persons;
 
header('Location: index.php');

?>