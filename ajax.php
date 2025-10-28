<?php
include "classes/autoload.php";
// on recuperer le lien envoyer au serveur 
$data = file_get_contents("php://input");

if ($data!="") {
    $data = json_decode($data , true);
}

if (isset($data['action']) && $data['action']=="like_post") {
    include "ajax/like_ajax.php";
    
}