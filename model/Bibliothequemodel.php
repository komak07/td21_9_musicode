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

function updateNoteMusique(PDO $pdo, string $mailUtil, int $idMus, int $note): bool
{
    $sql = '
        UPDATE BIBLIOTHEQUE
        SET note = :note
        WHERE mail_util = :mail_util AND id_mus = :id_mus
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':note', $note, PDO::PARAM_INT);
    $stmt->bindValue(':mail_util', $mailUtil, PDO::PARAM_STR);
    $stmt->bindValue(':id_mus', $idMus, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->rowCount() > 0;
}

function deleteMusicfromBibliotheque(PDO $pdo, string $mailUtil, int $idMus): bool
{
    $sql = '
        DELETE FROM BIBLIOTHEQUE
        WHERE mail_util = :mail_util AND id_mus = :id_mus
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':mail_util', $mailUtil, PDO::PARAM_STR);
    $stmt->bindValue(':id_mus', $idMus, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->rowCount() === 1;
}

function validerIdMusique(string|int $idMus): int
{
    $idNettoye = is_string($idMus) ? trim($idMus) : $idMus;
    $idValide = filter_var($idNettoye, FILTER_VALIDATE_INT);

    if ($idValide === false || $idValide === null || $idValide <= 0) {
        throw new InvalidArgumentException('Identifiant de musique invalide.');
    }

    return $idValide;
}

function validerNoteMusique(mixed $noteBrute): int
{
    $note = filter_var($noteBrute, FILTER_VALIDATE_INT);

    if ($note === false || $note === null || $note < 0 || $note > 5) {
        throw new InvalidArgumentException('La note doit être comprise entre 0 et 5.');
    }

    return $note;
}

function executerActionBibliotheque(
    PDO $pdo,
    string $mailUtil,
    string $action,
    string $idMusBrut,
    mixed $noteBrute = null
): ?string {
    if ($action === '') {
        return null;
    }

    $idMus = validerIdMusique($idMusBrut);

    if ($action === 'update') {
        $note = validerNoteMusique($noteBrute);
        updateNoteMusique($pdo, $mailUtil, $idMus, $note);
        return 'Note mise à jour.';
    }

    if ($action === 'delete') {
        if (!deleteMusicfromBibliotheque($pdo, $mailUtil, $idMus)) {
            throw new InvalidArgumentException('Cette musique n’est pas présente dans votre bibliothèque.');
        }
        return 'Musique retirée de votre bibliothèque.';
    }

    return null;
}

function formaterMusiquesBibliotheque(array $musiquesBDD): array
{
    return array_map(static function (array $musique): array {
        return [
            'id' => $musique['id_mus'],
            'title' => $musique['nom_mus'],
            'author' => $musique['aut_mus'],
            'duration' => $musique['dur_mus'],
            'album' => $musique['alb_mus'],
            'note' => $musique['note'],
        ];
    }, $musiquesBDD);
}

function getMusiquesBibliothequeFormatees(PDO $pdo, string $mailUtil): array
{
    return formaterMusiquesBibliotheque(getMusiquesBibliotheque($pdo, $mailUtil));
}

function ajouterMusiqueBibliotheque(PDO $pdo, string $mailUtil, int $idMus, int $noteDefaut = 2): bool
{
    $sql = '
        INSERT IGNORE INTO BIBLIOTHEQUE (mail_util, id_mus, note)
        VALUES (:mail_util, :id_mus, :note)
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'mail_util' => $mailUtil,
        'id_mus'    => $idMus,
        'note'      => $noteDefaut,
    ]);

    return $stmt->rowCount() > 0;
}

?>