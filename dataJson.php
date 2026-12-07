<?php

//ouvrir une session
session_start();
$person=$_SESSION['persons'] ?? [];
//calculer le nombre de personnes
$points=0;
foreach ($person as $p) {
    $points+=$p['points'];
}
//afficher les données sous forme json 
$data=[
    "persons" => $person,
    "lignes" => count($person),
    "points" => $points
];

$json=json_encode($data);

echo $json;


?>

<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TP 6</title>
    <link rel="stylesheet" href="style.css" />
</head>


    <body>
        <!-- rediriger vers index.php -->
        <button class="btn consoleBtn" onclick="window.location.href='index.php'">return</button>
        </body>
        
</html>