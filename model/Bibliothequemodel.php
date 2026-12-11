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

function validerIdMusique(string $idMus): string
{
    $idNettoye = trim($idMus);

    if (!preg_match('/^MUS\d+$/', $idNettoye)) {
        throw new InvalidArgumentException('Identifiant de musique invalide.');
    }

    return $idNettoye;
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

?>