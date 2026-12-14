<?php

function ajouter_musique(string $titre, string $artiste, int $dureeSecondes, ?string $album = null) : bool
{
    $pdo = get_bdd();

    $sql = "INSERT INTO MUSIQUE (nom_mus, aut_mus, dur_mus, alb_mus) 
            VALUES (:nom, :aut, :dur, :alb)";
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':nom' => $titre,
        ':aut' => $artiste,
        ':dur' => $dureeSecondes,
        ':alb' => !empty($album) ? $album : null,
    ]);
}



?>