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
                    $mdp = $_POST['mdp_util'] ?? 'test';


                    if (check_connexion($mail, $mdp)) {
                        header('Location: .');
                        exit;
                    } else {
                        $erreur = "Identifiants incorrects.";

                    }
                }
                require 'views/Connexion.php';
                break;

            case 'inscription':
                $erreur = null;

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $nom = trim($_POST['nom_util'] ?? '');
                    $mail = trim($_POST['mail_util'] ?? '');
                    $mdp = $_POST['mdp_util'] ?? '';
                    $mdpConfirm = $_POST['mdp_confirm'] ?? '';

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
                            header('Location: .');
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
                require_once 'controllers/NonConnecteController.php';
                break;


            default:
                require_once 'views/CatalogueNonConnectee.php';
                break;
        }
    } else {
        switch ($_GET['page']) {
            case 'deconnexion':
                $_SESSION = []; // Vide les variables de session
                session_destroy(); // Détruit la session sur le serveur

                header('Location: .');
                exit;
            case 'mon_compte':
                $erreur = null;
                $message = null;
                require_once('model/MonCompteModel.php');
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $nom = trim($_POST['nom'] ?? '');
                    $pwd = $_POST['pwd'] ?? '';
                    $pwdConfirm = $_POST['pwd_confirm'] ?? '';

                    if (empty($nom)) {
                        $erreur = "Le nom d'affichage ne peut pas être vide.";
                    } elseif (!empty($pwd) && $pwd !== $pwdConfirm) {
                        $erreur = "Les nouveaux mots de passe ne correspondent pas.";
                    } elseif (!empty($pwd) && strlen($pwd) < 6) {
                        $erreur = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
                    } else {
                        // Si $pwd est vide, on passe null (ou '') pour que modifier_util() ne change que le nom
                        $nouveauMdp = !empty($pwd) ? $pwd : null;

                        if (modifier_util($_SESSION['mail'], $nom, $nouveauMdp)) {
                            $message = "Vos informations ont bien été mises à jour.";
                        } else {
                            $erreur = "Une erreur est survenue lors de la mise à jour.";
                        }
                    }
                }

                require 'views/MonCompte.php';
                break;
            case 'bibliotheque':
                require 'controllers/BibliothequeController.php';
                break;
            case 'catalogue':
                require 'controllers/CatalogueConnecteeController.php';
                break;
            case 'ajoutMusique':
                if (!isset($_POST['titre']) && !isset($_POST['artiste'])) {
                    require_once 'controllers/AjoutMusiqueController.php';
                } else {
                    require_once 'model/AjoutMusiqueModel.php';
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $titre = trim($_POST['titre'] ?? '');
                        $artiste = trim($_POST['artiste'] ?? '');
                        $album = trim($_POST['album'] ?? '');
                        $minutes = (int) ($_POST['minutes'] ?? 0);
                        $seconds = (int) ($_POST['seconds'] ?? 0);

                        $dureeTotale = ($minutes * 60) + $seconds;

                        if (empty($titre) || empty($artiste)) {
                            $erreur = "Le titre et l'artiste sont obligatoires.";
                        } elseif (mb_strlen($titre) > 50 || mb_strlen($artiste) > 50 || mb_strlen($album) > 50) {
                            $erreur = "Les champs texte ne doivent pas dépasser 50 caractères.";
                        } elseif ($minutes < 0 || $seconds < 0 || $seconds > 59 || $dureeTotale <= 0) {
                            $erreur = "Veuillez saisir une durée valide (supérieure à 0 seconde).";
                        } else {
                            if (ajouter_musique($titre, $artiste, $dureeTotale, $album)) {
                                header('Location: ?page=catalogue');
                                exit;
                            } else {
                                $erreur = "Une erreur est survenue lors de l'enregistrement de la musique.";
                            }
                        }
                    }
                }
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
