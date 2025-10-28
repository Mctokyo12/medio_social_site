<?php

include 'classes/autoload.php';

// authentification de l'utilisateur
$login = new login();
$_SESSION['mybook_userid'] = isset($_SESSION['mybook_userid']) ? $_SESSION['mybook_userid'] : 0;
$user_data = $login->check_login($_SESSION['mybook_userid'] , false);
$USER = $user_data;

if (isset($URL[1]) && is_numeric($URL[1])) {
    $profile = new Profile();
    $profile_data = $profile->get_profile($URL[1]);
    if (is_array($profile_data)) {
        $user_data = $profile_data[0];
    }
}



// publication des postes

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    
    if (isset($_POST['first_name'])) {
        $class_setting = new settings();
        $class_setting->save_setting($_POST , $_SESSION['mybook_userid']);
    }else {
        $post = new Posts();
        $id = $_SESSION['mybook_userid'];
        $result = $post->create_post($id,$_POST,$_FILES);

        if ($result == "") {
            header("Location: ".ROOT."profile");
            die;
        }else {
            echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
                echo "the following errors occurents: <br><br> ";
                echo $result;
            echo "</div>";  
        }
    }
   

}

// affichages des posts
$post = new Posts();
$id = $user_data['userid'];
$posts = $post->get_posts($id);

// collect friends
$user = new User();
$friends = $user->get_following($user_data['userid'] , "user");

$image_class = new Image();


// check if this is from a notification
if (isset($URL[2])) {
    notification_seen($URL[2]);

 }

?>
<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title> Profile | Mybook </title>
        
	</head>
        <style type="text/css">
           
            #blue_bar{

                height: 50px;
                background-color: #405d9d;
                color: #d9dfed;
            }
            .textbox{
                width: 100%;
                display: inline-block;
                padding: 4px;
                border-radius: 5px;
                border: 1px solid black;
                font-size: 14px;
                height: 20px;
                margin: 14px 0;
            }
            #search_box{

                width: 400px;
                height: 20px;
                border-radius: 5px;
                border: none;
                padding: 4px;
                font-size: 14;
                background-image: url(images/search.png);
                background-repeat: no-repeat;
                background-position: right;
            }
            
            #profile_pic{
                width: 150px;
                margin-top: -200px;
                border-radius: 50%;
                border: solid 4px white;
            }
            
            #menu_button{
                width: 100px;
                display: inline-block;
                margin: 2px;
                

            }

            #friends_img{
                width: 75px;
                float: left;
                margin: 8px;

            }

            #friends_bar{
                background-color: white;
                min-height: 400px;
                margin-top: 20px;
                color: #aaa;
                padding: 8px;

            }

            #friends {
                clear: both;
                font-size: 12px;
                font-weight: bold;
                color: #405d9b; 
                
            }

            textarea{

                width: 100%;
                border: none;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                font-size: 14px;
                height: 60px;

            }

            #post_button{

                float: right;
                background-color: #405d9b;
                border: none;
                color: white;
                padding: 4px;
                font-size: 14px;
                border-radius: 2px;
                width: 50px;
                /* max-width: 50px; */
                cursor: pointer;
            }

            #post_bar{
                margin-top: 20px;
                background-color: white;
                padding: 10px;
            }

            #post{
                padding: 4px;
                font-size: 13px;
                display: flex;
                margin-bottom: 20px;
                
            }



        </style>
        
	<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #d0d8e4;">  
        <br>
        <?php
         include "header.php";
        ?>

        <!-- cover area-->
        <div style="width: 800px; margin: auto; min-height: 400px;">
            <div style="background-color: white; text-align: center; color: #405d9b;">
                <?php
                    $image = "images/cover.png";
                    if (file_exists($user_data['cover_image'])) {
                        // la fonction get_thumb_cover redimension la photo de couverture
                        $image = $image_class->get_thumb_cover($user_data['cover_image']);
                    }

                ?>
                <img src="<?=ROOT.$image?>" width="100%">
                
                <?php
                    $image = "images/user_male.jpg";
                    if ($user_data['gender']=="female") {
                        $image= "images/user_female.jpg";
                    }
                    
                    if (file_exists($user_data['profile_image'])) {
                        // la fonction get_thumb_profile redimension la photo de profile

                        $image = $image_class->get_thumb_profile($user_data['profile_image']);
                    }
                ?>
                <img id="profile_pic" src="<?=ROOT.$image?>"> <br>
                <?php 
                    if (i_own_content($user_data)) {?>
                        
                        <span>
                            <a href="<?=ROOT?>change_profile_image/profile" >change profile image</a> |
                            <a href="<?=ROOT?>change_profile_image/cover" >change cover</a>
                        </span><?php
                    }
                ?>
                <br>
                <div style="font-size: 20px;">
                    <a href="<?=ROOT?>profile/<?=$user_data['userid']?>">
                      <?= $user_data['first_name']." ".$user_data['last_name']?>
                      <br>
                      <span style="font-size:12px; text-align:center;">@<?=$user_data['tag_name']?></span>
                    </a>
                    <?php
                        $mylikes = "";
                        if ($user_data['likes']>0) {
                            $mylikes = "(". $user_data['likes'] ." follower)";
                        }
                    ?>

                    <a href="<?=ROOT?>like/user/<?=$user_data['userid']?>">
                        <input type="submit"  Value="Follow <?=$mylikes?>" id="post_button" style="margin-right: 10px; background-color: #9b409a; width:auto;">
                    </a>
                    <?php
                        if ($user_data['userid'] == $_SESSION['mybook_userid']) {?>
                            <a href="<?=ROOT?>messages">
                                <input type="submit"  Value="Messages" id="post_button" style="margin-right: 10px; background-color: #9b409a; width:auto;">
                            </a><?php
                        }else{?>
                            <a href="<?=ROOT?>messages/new/<?=$user_data['userid']?>">
                                <input type="submit"  Value="Message" id="post_button" style="margin-right: 10px; background-color: #9b409a; width:auto;">
                            </a><?php
                        }  
                    ?>
                </div>
                <br>

                <div id="menu_button"><a href="<?=ROOT?>home/<?=$user_data['userid']?>">Timeline</a> </div>
                <a href="<?=ROOT?>profile/<?= $user_data['userid']?>/about"><div id="menu_button"> About</div></a>
                <a href="<?=ROOT?>profile/<?= $user_data['userid']?>/followers"><div id="menu_button"> followers</div></a>
                <a href="<?=ROOT?>profile/<?= $user_data['userid']?>/following"><div id="menu_button"> Following</div></a>
                <a href="<?=ROOT?>profile/<?= $user_data['userid']?>/photos"><div id="menu_button"> Photos</div></a>
                <?php
                    if ($user_data['userid'] == $_SESSION['mybook_userid']) {?>
                        <a href="profile/<?=$user_data['userid']?>/setting"> <div id="menu_button"> Settings</div></a><?php
     
                    }
                ?>
   

            </div>
            <?php
                $section = "default";
                if (isset($URL[2])) {
                    $section = $URL[2];
                }

                if ($section == "default") {
                    include "profile_content_default.php";
                }elseif ($section == "photos") {
                    include "profile_content_photos.php";
                }elseif ($section == "followers") {
                   include "profile_content_followers.php";
                }elseif ($section == "following") {
                    include "profile_content_followings.php";
                }elseif ($section == "about") {
                    include "profile_content_about.php";
                }elseif ($section == "setting") {
                    include "profile_content_setting.php";
                }

            ?>
   
            
        </div>
       

    </body>
	
</html>

