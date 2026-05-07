<?php
session_start();
require_once 'basedonne.php'; 




$ticket_type = $_POST['tickettype'];
$quantite = $_POST['quantite'];
$prix_unitaire = $_POST['prixunitaire'];
$prixtotal = $_POST['prixtotal'];
$depart = $_POST['depart'];
$arrive= $_POST['arrive'];
$date_achat = date("d/m/Y H:i:s");
$date_voyage =$_POST['date_voyage'];
$heure_depart =$_POST['heure_depart'];

$stmt = $db->prepare("INSERT INTO achat_ticket (user_id	,type,quantite,prix_unitaire,prix_total	,depart	,arrive	,date_achat	,date_voyage,heure_depart	) 
    VALUES (:user_id, :type, :quantite, :prix_unitaire, :prix_total, :depart , :arrive ,:date_achat , :date_voyage , :heure_depart)");
$stmt->execute(['user_id' => $_SESSION['id'],'type' => $ticket_type, 'quantite' => $quantite,'prix_unitaire' => $prix_unitaire,'prix_total'=> $prixtotal
,'depart'=> $depart ,'arrive' => $arrive,'date_achat' => $date_achat ,'date_voyage' => $date_voyage,'heure_depart' => $heure_depart]);


header("Location: tunistransit.php");

?>