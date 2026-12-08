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

function updateNoteMusique(PDO $pdo, string $mailUtil, string $idMus, int $note): bool
{
    $sql = '
        UPDATE BIBLIOTHEQUE
        SET note = :note
        WHERE mail_util = :mail_util AND id_mus = :id_mus
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'note' => $note,
        'mail_util' => $mailUtil,
        'id_mus' => $idMus,
    ]);

    return $stmt->rowCount() > 0;
}

function deleteMusicfromBibliotheque(PDO $pdo, string $mailUtil, string $idMus): bool
{
    $sql = '
        DELETE FROM BIBLIOTHEQUE
        WHERE mail_util = :mail_util AND id_mus = :id_mus
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'mail_util' => $mailUtil,
        'id_mus' => $idMus,
    ]);

    return $stmt->rowCount() === 1;
}

?>