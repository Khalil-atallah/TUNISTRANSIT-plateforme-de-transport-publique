<?php
require_once 'basedonne.php'; 

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$mail = $_POST['mail'];
$genre = $_POST['genre'];
$datenaissance = $_POST['datenaissance'];
$telephone= $_POST['telephone'];
$pass = $_POST['password'];


$stmt = $db->prepare("INSERT INTO user(nom, prenom, mail, genre, date_naissance, telephone) VALUES (:nom, :prenom, :mail, :genre, :date_naissance, :telephone)");
$stmt->execute(['nom' => $nom,'mail' => $mail, 'prenom' => $prenom,'genre' => $genre,'date_naissance'=> $datenaissance,'telephone'=> $telephone]);

$stmtp = $db->prepare("SELECT * FROM user WHERE mail = :mail ");
$stmtp->execute(['mail' => $mail]);
$user_account = $stmtp->fetch();

$stmt2 = $db->prepare("INSERT INTO user_account(mail,password,user_id) VALUES (:mail,:password,:user_id)");
$stmt2->execute(['mail' => $mail ,'password'=>$pass,'user_id'=>$user_account['id']]);

header("Location: tunistransit.php");

?>