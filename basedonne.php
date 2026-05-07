<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=base_site_tunistransit;charset=utf8',
    'root', '');}
catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());}
?>