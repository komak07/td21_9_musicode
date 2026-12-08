<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

function get_bdd()
{
    $serveur = 'localhost';
    $base = $_ENV['BDDNAME'];
    $user = $_ENV['BDDUSER'];
    $password = $_ENV['BDDPASSWORD'];

    $dsn = "mysql:host=$serveur;dbname=$base;charset=utf8mb4";

    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $pdo;
}

?>