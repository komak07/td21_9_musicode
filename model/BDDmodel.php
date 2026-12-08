<?php

require '../.env';

function get_bdd()
{
    $serveur = "localhost";
    $base = $_ENV['BDDNAME'];
    $user = $_ENV['BDDUSER'];
    $password = $_ENV['BDDPASSWORD'];

    $dsn = "mysql:host=$serveur;dbname=$base;charset=utf8mb4";
    return new PDO($dsn, $user, $password);
}

?>