<?php
$host = 'localhost:3307';
$db = 'partage_de_recettes';
$user        = 'root';
$password    = '';
$charset = 'utf8';
$querrySql = "SELECT * FROM recipes WHERE is_enabled = :is_enabled";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $mysqlClient = new PDO($dsn, $user, $password);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>