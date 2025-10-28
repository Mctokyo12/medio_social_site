<?php
include "classes/autoload.php";
// authentification de l'utilisateur
$login = new login();
$user_data = $login->check_login($_SESSION['mybook_userid']);

$_GET['type'] = isset($URL[1]) ? $URL[1] : null;
$_GET['id'] = isset($URL[2]) ? $URL[2] : null;

if (isset($_GET['type']) and isset($_GET['id'])) {
    if (is_numeric($_GET['id'])) {
       $allowed[] = "post";
       $allowed[] = "user";
       $allowed[] = "comment";
       if (in_array($_GET['type'] , $allowed)) {
         $Post = new Posts();
         $user_class = new User();
         $Post->like_post($_GET['id'] ,$_GET['type'] ,$_SESSION['mybook_userid']);
         if ($_GET['type'] == "user") {
            $user_class->follower_us($_GET['id'] , $_GET['type'] , $_SESSION['mybook_userid']);
         }
       }
    }
}

header("Location: ".$_SERVER['HTTP_REFERER']);
