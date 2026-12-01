<?php

function getMusiquesBibliotheque(PDO $pdo, string $mailUtil): array
{
    $sql = '
        SELECT m.id_mus, m.nom_mus, m.aut_mus, m.dur_mus, m.alb_mus, b.note
        FROM BIBLIOTHEQUE b
        JOIN MUSIQUE m ON b.id_mus = m.id_mus
        WHERE b.mail_util = :mail_util
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['mail_util' => $mailUtil]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>