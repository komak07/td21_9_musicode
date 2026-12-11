<?php

require_once __DIR__ . '/../model/BDDmodel.php';
require_once __DIR__ . '/../model/Bibliothequemodel.php';

$mailUtil = $_SESSION['mail'] ?? null;
$message = '';
$erreur = '';
$musics = [];

try {
    if (!is_string($mailUtil) || trim($mailUtil) === '') {
        throw new InvalidArgumentException('Utilisateur non connecté ou e-mail introuvable en session.');
    }

    $pdo = get_bdd();

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $action = (string) ($_POST['action'] ?? '');
        $idMus = (string) ($_POST['id_mus'] ?? '');
        $rating = $_POST['rating'] ?? null;

        $retourAction = executerActionBibliotheque($pdo, $mailUtil, $action, $idMus, $rating);
        if ($retourAction !== null) {
            $message = $retourAction;
        }
    }

    $musics = getMusiquesBibliothequeFormatees($pdo, $mailUtil);
} catch (PDOException | InvalidArgumentException $exception) {
    $musics = [];
    $erreur = $exception->getMessage();
}

require __DIR__ . '/../views/Bibliotheque.php';