<?php
require_once 'basedonne.php'; 

$mail_saisi = $_POST['mail'];
$pass_saisi = $_POST['password'];


$stmt = $db->prepare("SELECT * FROM user_account WHERE mail = :mail AND password = :password");
$stmt->execute(['mail' => $mail_saisi, 'password' => $pass_saisi]);
$user_account = $stmt->fetch();


if ($user_account) {
    
    session_start();
    $user = $db->prepare("SELECT * FROM user WHERE id = :id");
    $user->execute(['id' => $user_account['user_id']]);

    $user_donnes = $user->fetch();

    $_SESSION['nom']= $user_donnes['nom'];
    $_SESSION['prenom']= $user_donnes['prenom'];
    $_SESSION['telephone']= $user_donnes['telephone'];
    $_SESSION['date_naissance']= $user_donnes['date_naissance'];
    $_SESSION['genre']= $user_donnes['genre'];
    $_SESSION['id']= $user_donnes['id'];
    $_SESSION['mail']= $user_donnes['mail'];

    header("Location: tunistransit.php");


    exit();


    
} else {
    
    echo "Email ou mot de passe incorrect.";

}
?>