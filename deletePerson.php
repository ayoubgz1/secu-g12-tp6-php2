<?php
//supprimer une personne du tableau
//ouvrire une  session 
session_start();
$id = $_POST['id'];
unset($_SESSION['persons'][$id]);
//redirection vers index.php
header('Location: index.php');

?>