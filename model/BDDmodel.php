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

?>