<?php

require '../.env';

function get_bdd()
{
    $serveur = "localhost";
    $base = "musicode_21_9";
    $user = "root";
    $password = "";

    $dsn = "mysql:host=$serveur;dbname=$base;charset=utf8mb4";
    return new PDO($dsn, $user, $password);
}

function get_musiques(){
    $BDD = get_bdd();

    $query = "SELECT * FROM MUSIQUE";
    $stmt = $BDD->query($query);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>