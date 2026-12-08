<?php

function get_musiques(){

    $pdo = get_bdd();

    $sql = "SELECT * FROM musique";
    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function check_connexion($mail,$mdp){
    $pdo = get_bdd();

    $sql = "SELECT mail_util, mdp_util FROM utilisateur WHERE mail_util = :mail";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':mail' => $mail]);

    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
    if($utilisateur){
        echo "c'est bon , mdp camille123 = ".password_hash('camille123', PASSWORD_DEFAULT);
        if(password_verify($mdp, $utilisateur['mdp_util'])){
            echo "Connecté, vraiment";
        }
    }
    if ($utilisateur && password_verify($mdp, $utilisateur['mdp_util'])) {
        session_regenerate_id(true);
        $_SESSION['connecte'] = true;
        $_SESSION['mail'] = $utilisateur['mail_util'];
        return true;
    }

    return false;
}


?>