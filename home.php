<?php

include 'classes/autoload.php';



// authentification de l'utilisateur
$login = new login();
$user_data = $login->check_login($_SESSION['mybook_userid']);
$USER = $user_data;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $profile = new Profile();
    $profile_data = $profile->get_profile($_GET['id']);
    if (is_array($profile_data)) {
        $user_data = $profile_data[0];
    }
}

// publication des postes

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $post = new Posts();
    $id = $_SESSION['mybook_userid'];
    $result = $post->create_post($id,$_POST,$_FILES);

    if ($result == "") {
        header("Location:" .ROOT."home");
        die;
    }else {
        echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
            echo "the following errors occurents: <br><br> ";
            echo $result;
        echo "</div>";  
    }

}


?>

<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title> Timeline | Mybook </title>
        
	</head>
        <style type="text/css">
           
            #blue_bar{

                height: 50px;
                background-color: #405d9d;
                color: #d9dfed;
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
                margin-top: 150px;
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
                /* background-color: white; */
                min-height: 400px;

                color: #aaa;
                padding: 8px;
                /* display: flex; */
                justify-content: center; 
                align-self: flex-start; 
                
                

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
        <!-- top bar-->
        <?php
            include 'header.php';
        ?>

        <!-- cover area-->
        <div style="width: 800px; margin: auto; min-height: 400px;">
            <!--- below cover area-->
            <div style="display: flex;"> 
                <div id="friends_bar">
                    <div>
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
                        <h5 style="margin-top:0.3rem;" ><a href="<?=ROOT?>profile" style="color:white; text-decoration:none;"><?= $user_data['first_name']." ".$user_data['last_name']?></a></h5>
                    </div>

                </div>
                <!--- posts area-->
                <div style=" min-height: 400px; flex: 2.5; padding: 20px; padding-right: 0px;"> 

                    <div style="border: solid thin #aaa; padding: 10px; background-color: white;">
                        <form  method="post" enctype="multipart/form-data">
                            <textarea name="post" placeholder="What's on your mind?"></textarea>
                            <input type="file" name="file" id="">
                            <input id="post_button" type="submit" Value="Post">
                        </form>
                    </div>

                    <!-- posts-->
                    <div id="post_bar">
                        
                        <?php

                            //  pour la pagination    
                            $page_number = 1;
                            $page_number = (isset($_GET['page'])) ? (int) $_GET['page'] : 1 ;
                            $page_number = ($page_number < 1) ? 1 : $page_number ;
                            
                            $limit = 3;
                            $offset = ($page_number - 1)*$limit;
                            
                            $DB = new Database();
                            $post = new Posts();
                            $image_class = new Image();
                            $follower_ids = false;
                            $posts = false; 
                            $user_class = new User();
                            $followers = $user_class->get_following($_SESSION['mybook_userid'] ,'user');
                           
                            if (is_array($followers)) {
                                $follower_ids =  array_column($followers , 'userid');
                                $follower_ids = implode("','" , $follower_ids);
                            }

                            if ($follower_ids) {
                                $userid = $_SESSION['mybook_userid'];
                                $query = "SELECT * FROM posts where parent = 0 and ( userid = $userid  ||  userid in ('".$follower_ids."'))  ORDER BY id DESC LIMIT $limit OFFSET $offset ";
                                $posts = $DB->read($query);
                                
                            }

                           
                            if ($posts and !empty($posts)) {
                                
                                foreach ($posts as $ROW) {
                                    $user = new User();
                                    $ROW_user = $user->get_user($ROW['userid']);
                                    include "post.php";
                                }
                            }

                            // get url 
                            $pg = pagination_link();     

                        ?>
                            
                    </div>
                    <a href="<?=$pg['prev_page']?>">
                        <input type="button" id="post_button" value="Prev page" style="float: left; width:150px">
                    </a>
                    <a href="<?=$pg['next_page']?>">
                        <input type="button" id="post_button" value="next page" style="float: right; width:150px">
                    </a>
                
                </div>

            </div>
            
        </div>

    </body>
	
</html>

