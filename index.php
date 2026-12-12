<?php
session_start();
require 'model/BDDmodel.php';
require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();
if (isset($_GET['page'])) {
    if (((!isset($_SESSION['connecte'])) || (!$_SESSION['connecte']))) {
        require 'model/NonConnecteModel.php';
        switch ($_GET['page']) {
            case 'connexion':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $mail = trim($_POST['mail_util'] ?? 'testmail');
                    $mdp  = $_POST['mdp_util'] ?? 'test';


                    if (check_connexion($mail, $mdp)) {
                        header('Location: index.php');
                        exit;
                    } else {
                        $erreur = "Identifiants incorrects.";
                        echo $erreur."ceci est un text";
                    }
                }
                require 'views/Connexion.php';
                break;

            case 'inscription':
                $erreur = null;

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $nom          = trim($_POST['nom_util'] ?? '');
                    $mail         = trim($_POST['mail_util'] ?? '');
                    $mdp          = $_POST['mdp_util'] ?? '';
                    $mdpConfirm   = $_POST['mdp_confirm'] ?? '';

                    if (empty($nom) || empty($mail) || empty($mdp)) {
                        $erreur = "Tous les champs sont obligatoires.";
                    } elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
                        $erreur = "L'adresse e-mail n'est pas valide.";
                    } elseif ($mdp !== $mdpConfirm) {
                        $erreur = "Les mots de passe ne correspondent pas.";
                    } elseif (strlen($mdp) < 6) {
                        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
                    } else {
                        if (inscrire_util($nom, $mail, $mdp)) {
                            // Option A : Connecter directement l'utilisateur après inscription
                            session_regenerate_id(true);
                            $_SESSION['connecte'] = true;
                            $_SESSION['mail'] = $mail;
                            header('Location: index.php');
                            exit;

                            // Option B : Le renvoyer vers la page de connexion
                            // header('Location: index.php?page=connexion');
                            // exit;
                        } else {
                            $erreur = "Cette adresse e-mail est déjà utilisée.";
                        }
                    }
                }

                require 'views/Inscription.php';
                break;


            case 'catalogue':
                require 'controllers/NonConnecteController.php';
                break;

            default:
                require 'views/CatalogueNonConnectee.php';
                break;
        }
    } else {
        switch ($_GET['page']) {
            case 'deconnexion':
                $_SESSION = []; // Vide les variables de session
                session_destroy(); // Détruit la session sur le serveur

                header('Location: index.php');
                exit;
            case 'mon_compte':
                require 'views/MonCompte.php';
                break;
            case 'bibliotheque':
                require 'controllers/BibliothequeController.php';
                break;
            case 'catalogue':
                require 'controllers/CatalogueConnecteeController.php';
                break;
            
            default:
                require 'controllers/BibliothequeController.php';
        }
    }
} else {// Si aucune page n'est spécifiée, on redirige vers la page par défaut
    if (!isset($_SESSION['connecte']) || !$_SESSION['connecte']) {
        require 'controllers/NonConnecteController.php'; // Charge les musiques + la vue CatalogueNonConnectee
    } else {
        require 'controllers/BibliothequeController.php';
    }
}
