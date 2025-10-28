<?php
include 'classes/autoload.php';

$login = new login();
$user_data = $login->check_login($_SESSION['mybook_userid']);
$USER = $user_data;
if (isset($URL[2]) && is_numeric($URL[2])) {
    $profile = new Profile();
    $profile_data = $profile->get_profile($URL[2]);
    if (is_array($profile_data)) {
        $user_data = $profile_data[0];
    }
}

// authentification de l'utilisateur
$login = new login();
$user_data = $login->check_login($_SESSION['mybook_userid']);
$Error  = "";
$Post = new Posts();
$likes = false;
if (isset($URL[2]) and isset($URL[1])) {
   $likes  = $Post->get_likes($URL[2] , $URL[1]);

}else {
    $Error = "no information was fount ";
}


?>

<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title> People like | Mybook </title>
        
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
                        
                        $User = new User();
                         $image_class = new Image();

                        if (is_array($likes)) {
                            
                            
                            foreach ($likes as $ROW) {
                                $ROW_friend = $User->get_user($ROW['userid']);
                                include('user.php');
                                
                            }

                        }
                        

                      
                      
                      ?>
                      
                      <br style="clear:both">

                    </div>

                
                </div>

            </div>
            
        </div>

    </body>
	
</html>

