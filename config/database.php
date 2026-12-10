<?php
// Fichier : config/database.php

// 1. Paramètres de connexion à votre serveur local
$host     = 'localhost';      // Adresse du serveur MySQL
$dbname   = 'imo_boutique';    // Le nom exact de votre base de données
$username = 'root';           // Identifiant par défaut en local (XAMPP/WAMP/Laragon)
$password = '';               // Mot de passe (vide par défaut sur Windows/Linux, 'root' sur MAMP Mac)
$charset  = 'utf8mb4';        // Encodage pour gérer les accents et caractères spéciaux

// 2. Construction de la chaîne de connexion (DSN)
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// 3. Options de sécurité et de confort
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Affiche une erreur claire en cas de problème SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retourne les résultats sous forme de tableaux associatifs
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Renforce la protection contre les injections SQL
];

// 4. Tentative de connexion
try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Si la connexion échoue, on arrête le script et on affiche la raison
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
