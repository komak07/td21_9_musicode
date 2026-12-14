<?php

function check_connexion($mail,$mdp){
    $pdo = get_bdd();

    $sql = "SELECT mail_util, mdp_util FROM utilisateur WHERE mail_util = :mail";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':mail' => $mail]);

    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    //var_dump($mail, $utilisateur, $utilisateur ? password_verify($mdp, $utilisateur['mdp_util']) : null);
    if ($utilisateur && password_verify($mdp, $utilisateur['mdp_util'])) {
        session_regenerate_id(true);
        $_SESSION['connecte'] = true;
        $_SESSION['mail'] = $utilisateur['mail_util'];
        return true;
    }
    
    return false;
}

function inscrire_util(string $nom, string $mail, string$mdp): bool
{
    echo "inscription !!!";
    $pdo = get_bdd();

    // 1. Vérifier si l'email existe déjà en base
    $stmt =$pdo->prepare("SELECT mail_util FROM utilisateur WHERE mail_util = :mail");
    $stmt->execute([':mail' =>$mail]);

    if ($stmt->fetch()) {
        return false; // L'adresse e-mail est déjà prise
    }

    // 2. Hacher le mot de passe
    $mdpHache = password_hash($mdp, PASSWORD_DEFAULT);

    // 3. Insérer le nouvel utilisateur (adapte les colonnes selon ton scriptV1.sql)
    $sql = "INSERT INTO utilisateur (mail_util, nom_util, mdp_util) 
            VALUES (:mail, :nom, :mdp)";
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':mail' => $mail,
        ':nom'  => $nom,
        ':mdp'  => $mdpHache,
    ]);
}

function get_musiques(){

    $pdo = get_bdd();

    $sql = "SELECT * FROM musique";
    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>