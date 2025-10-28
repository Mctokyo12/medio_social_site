<?php
$URL = split_url_from_string($data['link']);


$_GET['type'] = isset($URL[6]) ? $URL[6] : null;
$_GET['id'] = isset($URL[7]) ? $URL[7] : null;


$login = new login();
$_SESSION['mybook_userid'] = isset($_SESSION['mybook_userid']) ? $_SESSION['mybook_userid'] : 0;
$user_data = $login->check_login($_SESSION['mybook_userid'] , false);

// check  if not logged in
if ($_SESSION['mybook_userid']==0) {
    $obj = (object)[];
    $obj->action = "like_post";
    echo json_encode($obj);
    die; 
} 


// $query_string = explode("?" , $data['link']);
// $query_string  = end($query_string);
// $str = explode("&" , $query_string);
// foreach ($str as $value) {
//     $value = explode("=" , $value);
//     $_GET[$value[0]] = $value[1];
// } 

$_GET['id']  = addslashes($_GET['id']);
$_GET['type']  = addslashes($_GET['type']);


if (isset($_GET['type']) and isset($_GET['id'])) {
    $Post = new Posts();

    if (is_numeric($_GET['id'])) {
       $allowed[] = "post";
       $allowed[] = "user";
       $allowed[] = "comment";
       if (in_array($_GET['type'] , $allowed)) {
          $user_class = new User();
          $Post->like_post($_GET['id'] ,$_GET['type'] ,$_SESSION['mybook_userid']);
          if ($_GET['type'] == "user") {
            $user_class->follower_us($_GET['id'] , $_GET['type'] , $_SESSION['mybook_userid']);
          }
       }
    }

    // read likes 
    $likes = $Post->get_likes($_GET['id'] , $_GET['type']);

    // created info 
    $i_likes = false;
    $likes = array();
    $info = "";

    if (isset($_SESSION['mybook_userid'])) {
        $DB = new Database();

        $query = "SELECT likes FROM likes WHERE type = 'post' && contentid = '$_GET[id]' LIMIT 1";    
        $result =  $DB->read($query);
        // var_dump($result);

        // on verifier si le tableaux n'est pas vide
        if (is_array($result) and !empty($result)) {

            $likes = json_decode($result[0]['likes'] , true);
            $userlis = array_column($likes , 'userid');

            if (in_array($_SESSION['mybook_userid'] , $userlis)) {
                $i_likes = true;
            }
        }
    }
    $like_count = count($likes);

    if($like_count > 0) {
        
        if ($like_count == 1) {
            if ($i_likes) {

                $info .= "<span style='float:left;'> you  like this post </span>";
                
            }else {
                $info .=  "<span style='float:left;'> 1 person like this post </span>";
                
            }
            
        }else {
            if ($i_likes) {
                $text = "others";
                if ($like_count-1 == 1) {
                    $text = "other";
                }

                $info .="<span style='float:left;'> you and ".($like_count - 1)." $text people like this post </span>";

            }else {

                $info .= "<span style='float:left;'>".$like_count."people like this post </span>";
                
            }
            
        }
    }
    
        
    
        
    $obj = (object)[];
    $obj->likes = count($likes);
    $obj->action = "like_post";
    $obj->info = $info;
    $obj->id = "info_$_GET[id]";


    echo json_encode($obj);

}

// header("Location: ".$_SERVER['HTTP_REFERER']);
