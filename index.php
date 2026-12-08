<?php
session_start();
require 'model/BDDmodel.php';
require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

if (((!isset($_SESSION['connecte'])) || (!$_SESSION['connecte']) )&& isset($_GET['page']) ) {
    switch ($_GET['page']) {
        case 'connexion':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $mail = trim($_POST['mail_util'] ?? 'testmail');
                $mdp  = $_POST['mdp_util'] ?? 'test';
                require 'model/NonConnecteModel.php';

                if (check_connexion($mail, $mdp)) {
                    //header('Location: index.php');

                    require 'views/Bibliotheque.php';
                    exit;
                } else {
                    $erreur = "Identifiants incorrects.";
                    echo $erreur;
                }
            }
            require 'views/Connexion.php';
            break;

        case 'inscription':
            require 'views/Inscription.php';
            break;

        case 'catalogue':
            require 'controllers/NonConnecteController.php';
            break;

        default:
            require 'views/CatalogueNonConnectee.php';
            break;
    }
}else{
    require 'views/Bibliotheque.php';
}
