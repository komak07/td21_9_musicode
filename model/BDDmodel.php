<?php

require '../.env';

function get_bdd()
{
    $serveur = "localhost";
    $base = BDDNAME;
    $user = BDDUSER;
    $password = BDDPASSWORD;

    $dsn = "mysql:host=$serveur;dbname=$base;charset=utf8mb4";
    return new PDO($dsn, $user, $password);
}

function get_part_name($id)
{
    $bdd = get_bdd();
    $query = $bdd->query('SELECT nom_util FROM utilisateur WHERE id = ' . $id);
    return $query->fetch(PDO::FETCH_ASSOC);
}

?>