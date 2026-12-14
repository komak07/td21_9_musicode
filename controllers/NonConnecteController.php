<?php

require_once __DIR__ . '/../model/NonConnecteModel.php';

$listeMusiques = get_musiques();
$ficheMusique = null;

if (isset($_GET['fiche']) && $_GET['fiche'] !== '') {
    $idFiche = (string) $_GET['fiche'];
    foreach ($listeMusiques as $m) {
        if ((string) $m['id_mus'] === $idFiche) {
            $ficheMusique = $m;
            break;
        }
    }
}

require __DIR__ . '/../views/CatalogueNonConnectee.php';