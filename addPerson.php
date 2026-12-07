<?php
//ajouter une personne au tableau 
//ouvrire une session
 session_start();
//verifier si les données sont bien envoyées
$persons = $_SESSION['persons'] ?? [];

is_array($persons) ? : $persons = [];
//recupere les données post
$newName = $_POST['nom'];
$newPrenom = $_POST['prenom'];
$newPoints = $_POST['points'];
//taille du tableau
$length = count($persons);
//ajouter les données au tableau
$persons[$length + 1] = [
    "nom" => $newName,
    "prenom" => $newPrenom,
    "points" => (int)$newPoints
];
//sauvegarder les données dans la session
$_SESSION['persons'] = $persons;
 //redirection vers index.php
header('Location: index.php');

?>