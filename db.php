<?php
$host = "ftp.worldappli.com";
$dbname = "world1362078_4nsxrf";
$username = "world1362078"; // adapte
$password = "bvvukj0svp";     // adapte

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   // echo "Connexion réussie à la base de données.";
} catch(PDOException $e) {
    die("Erreur DB: " . $e->getMessage());
}