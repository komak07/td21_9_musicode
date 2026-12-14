<?php

require_once __DIR__ . '/../model/BDDmodel.php';
require_once __DIR__ . '/../model/Bibliothequemodel.php';
require_once __DIR__ . '/../model/NonConnecteModel.php';

$mailUtil = $_SESSION['mail'] ?? null;
$message = '';
$erreur = '';
$musiques = [];
$ficheMusique = null;

try {
    if (!is_string($mailUtil) || trim($mailUtil) === '') {
        throw new InvalidArgumentException('Utilisateur non connecté ou e-mail introuvable en session.');
    }

    $pdo = get_bdd();

    if (
        ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
        && ($_POST['action'] ?? '') === 'add_bibliotheque'
    ) {
        $idMus = filter_input(INPUT_POST, 'id_mus', FILTER_VALIDATE_INT);

        if ($idMus === false || $idMus === null || $idMus <= 0) {
            throw new InvalidArgumentException('Identifiant de musique invalide.');
        }

        $ajoute = ajouterMusiqueBibliotheque($pdo, $mailUtil, $idMus, 2);

        if ($ajoute) {
            $message = 'Musique ajoutée à votre bibliothèque (note par défaut : 2).';
        } else {
            $erreur = 'Cette musique est déjà dans votre bibliothèque.';
        }
    }

    $musiques = get_musiques();

    if (isset($_GET['fiche']) && $_GET['fiche'] !== '') {
        $idFiche = (string) $_GET['fiche'];
        foreach ($musiques as $m) {
            if ((string) $m['id_mus'] === $idFiche) {
                $ficheMusique = $m;
                break;
            }
        }
    }
} catch (PDOException | InvalidArgumentException $exception) {
    $erreur = $exception->getMessage();
}

require __DIR__ . '/../views/CatalogueConnectee.php';