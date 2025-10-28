<?php
include 'classes/autoload.php';



// authentification de l'utilisateur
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

if (isset($_SERVER['HTTP_REFERER']) && !strstr($_SERVER['HTTP_REFERER'] , "/delete_post/")) {
    $_SESSION['return_to'] = $_SERVER['HTTP_REFERER'];
}
$time = new Time();
$Error  = "";
$Post = new Posts();
if (isset($URL[1])) {
    if ($URL[1]=="msg") {
        $msg_class = new Messages();

       $msg_row =  $msg_class->read_one($URL[2]);

        if (!$msg_row) {
            $Error = "access denied! you can delete this message";
        
        }
    }else if ($URL[1]=="thread") {
        $msg_row = false;

        $msg_class = new Messages();
        
        if (isset($URL[2])) {
          $msg_row =  $msg_class->read_one_thread($URL[2]);
        }

 
        if (!$msg_row) {
            $Error = "access denied! you can delete this message";
         
        }
    }else{
        
        $ROW =  $Post->get_one_posts($URL[1]);

        if (!$ROW) {
            $Error = "no such post was fount";
        }else {
            if (!i_own_content($ROW))  {
                $Error = "access denied! you can delete this file";
            }
        }
    }


}else {
    $Error = "no such post was fount ";
}



if ($Error== "" && $_SERVER['REQUEST_METHOD'] == "POST") {
    
    if ($URL[1] == "msg") {
        $msg_class->delete_one($_POST['id']);
    }else if ($URL[1] == "thread") {
        $msg_class->delete_one_thread($_POST['id']);
    }else {
        $Post->delete_one_posts($_POST['postid']);
    }
    
    header("Location: ".$_SESSION['return_to']);
}

?>

<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title> Delete | Mybook </title>
        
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

            #message_left{
                padding: 4px;
                font-size: 13px;
                display: flex;
                margin: 8px;
                width: 60%;
                float: left;
                border-radius: 10px;
                background-color: #eee;
                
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
                        <form action="" method="post">
                            <?php
                                if ($Error !="") {
                                    echo $Error;
                                }else{
                                    if (isset($URL[1]) && $URL[1]=="msg") {
                                        echo "are you sure you want to delete this message ? <br><br>";
                                        $user = new User();
                                        $ROW_user = $user->get_user($msg_row['sender']);
                                        $image_class = new Image();
                                        include "message_left.php"; ?>
                                        <input type="hidden" value="<?=$msg_row['id']?>" name="id">
                                        <input id="post_button" type="submit" Value="Delete"><?php
                                    }else if (isset($URL[1]) && $URL[1]=="thread") {
                                        echo "are you sure you want to delete this thread ? <br><br>";
                                        $user = new User();
                                        $ROW_user = $user->get_user($msg_row['sender']);
                                        $image_class = new Image();
                                        include "message_left.php"; ?>
                                        <input type="hidden" value="<?=$msg_row['msgid']?>" name="id">
                                        <input id="post_button" type="submit" Value="Delete"><?php
                                    }else{
                                        echo "are you sure you want to delete this post <br><br>";
                                        $user = new User();
                                        $ROW_user = $user->get_user($ROW['userid']);
                                        $image_class = new Image();
                                        include "post_delete.php"; ?>
                                        <input type="hidden" value="<?=$ROW['postid']?>" name="postid">
                                        <input id="post_button" type="submit" Value="Delete"><?php
                                    }
                                }
                            ?>
                                 

                            <br style="clear:both;">
                  
                        </form>
                        <br>
                    
                    </div>

                
                </div>

            </div>
            
        </div>

    </body>
	
</html>

