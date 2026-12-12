<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

function get_bdd()
{
    $serveur = 'localhost';
    $base = $_ENV['BDD_NAME'];
    $user = $_ENV['BDD_USER'];
    $password = $_ENV['BDD_PASSWORD'];

    $dsn = "mysql:host=$serveur;dbname=$base;charset=utf8mb4";

    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $pdo;
}
/* au lancement du projet, il y a une erreur de double appelle avec NonConnecteModel.php, donc j'ai commenté la fonction get_musiques() ici pour éviter le conflit.
function get_musiques(){
    $BDD = get_bdd();

    $query = "SELECT * FROM MUSIQUE";
    $stmt = $BDD->query($query);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
*/

function get_util($mail){
    $pdo = get_bdd();

    $sql = "SELECT * FROM utilisateur WHERE mail_util = :mail";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':mail' => $mail]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>