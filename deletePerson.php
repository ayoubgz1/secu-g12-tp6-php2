<?php

session_start();
$id = $_POST['id'];
unset($_SESSION['persons'][$id]);
header('Location: index.php');

?>