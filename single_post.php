<?php
include 'classes/autoload.php';
$login = new login();
$user_data = $login->check_login($_SESSION['mybook_userid']);
$USER = $user_data;
if (isset($URL[1]) && is_numeric($URL[1])) {
    $profile = new Profile();
    $profile_data = $profile->get_profile($URL[1]);
    if (is_array($profile_data) and !empty($profile_data)) {
        $user_data = $profile_data[0];
    }
}

$time = new Time();

// authentification de l'utilisateur
$login = new login();
$user_data = $login->check_login($_SESSION['mybook_userid']);
$Error  = "";
$Post = new Posts();

if (isset($URL[1])) {
   $ROW = $Post->get_one_posts($URL[1]);
   
}else {
    $Error = "no posts was fount ";
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    
    
    $post = new Posts();

    $id = $_SESSION['mybook_userid'];
    $result = $post->create_post($id,$_POST,$_FILES);

    if ($result == "") {
        header("Location: ".ROOT."single_post/".$URL[1]);
        die;
    }else {
        echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
            echo "the following errors occurents: <br><br> ";
            echo $resulte;
        echo "</div>";  
    }
    
   

}


?>

<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title> Single post| Mybook </title>
        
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
                /* background-color: white; */
                min-height: 400px;
                margin-top: 20px;
                color: #aaa;
                padding: 8px;
                display: flex;
                justify-content: center;
                align-items: center;
                text-align: center;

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
                
                <!--- posts area-->
                <div style=" min-height: 400px; flex: 2.5; padding: 20px; padding-right: 0px;"> 

                    <div style="border: solid thin #aaa; padding: 10px; background-color: white;">
                      <?php
                        // check if this is from a notification
                        if (isset($URL[2])) {
                           notification_seen($URL[2]);

                        }

                        $user = new User();
                        $image_class = new Image();

                        if (is_array($ROW)) {
                           $ROW_user = $user->get_user($ROW['userid']);
                           if ($ROW['parent']==0) {
                                include "post.php";
                           }else {
                             include "comment.php";
                           }
                        }                      
                      ?>
                        <?php if ($ROW['parent']==0):?>
                      
                            <br style="clear:both">
                            <div style="border: solid thin #aaa; padding: 10px; background-color: white;">
                                <form  method="post" enctype="multipart/form-data">
                                    <textarea name="post" placeholder="What's on your comment?"></textarea>
                                    <input type="file" name="file" id="">
                                    <input type="hidden" name="parent" id="" Value="<?=$ROW['postid']?>">

                                    <input id="post_button" type="submit" Value="Post">
                                </form>
                            
                            </div>
                     
                        <?php else: ?>
                            <a href="<?=ROOT?>single_post/<?=$ROW['parent']?>">
                                <input type="button" style="width: auto; float:left; cursor:pointer;" id="post_button" value="Back To main post">
                            </a>
                        <?php endif; ?>


                        <br>
                        <?php
                          $coments = $Post->get_comments($ROW['postid']);
                          if (is_array($coments) and !empty($coments)) {
                            foreach ($coments as $ROW) {
                                $ROW_user = $user->get_user($ROW['userid']);
                                include "comment.php";
                            }
                          }
            
                          $pg = pagination_link();  
                        
                        ?>
                        <?php if ($ROW['parent']==0):?>
                            <a href="<?=$pg['prev_page']?>">
                                <input type="button" id="post_button" value="Prev page" style="float: left; width:150px">
                            </a>
                            <a href="<?=$pg['next_page']?>">
                                <input type="button" id="post_button" value="next page" style="float: right; width:150px">
                            </a>
                        <?php endif ;?>
                

                    </div>

                
                </div>

            </div>
            
        </div>

    </body>
	
</html>

