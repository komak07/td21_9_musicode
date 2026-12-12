<?php 

function modifier_util(string $mail, string $nom, ?string $nouveauMdp = null): bool
{
    $pdo = get_bdd();

    if ($nouveauMdp !== null) {
        // Cas 1 : l'utilisateur a saisi un nouveau mot de passe -> on met à jour nom + mot de passe haché
        $sql = "UPDATE utilisateur 
                SET nom_util = :nom, mdp_util = :mdp 
                WHERE mail_util = :mail";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':nom'  => $nom,
            ':mdp'  => password_hash($nouveauMdp, PASSWORD_DEFAULT),
            ':mail' => $mail,
        ]);
    } else {
        // Cas 2 : le champ mot de passe est resté vide -> on met à jour uniquement le nom
        $sql = "UPDATE utilisateur 
                SET nom_util = :nom 
                WHERE mail_util = :mail";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':nom'  => $nom,
            ':mail' => $mail,
        ]);
    }
}

?>