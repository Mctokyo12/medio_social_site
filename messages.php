<?php
include 'classes/autoload.php';

$Error= "";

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
$time = new Time();
$msg_class = new Messages();
// check if other threas already existe
if (isset($URL[1]) && $URL[1] == "new") {
    $old_thread = $msg_class->read($URL[2]);
    if (isset($old_thread) and !empty($old_thread)) {
        // redirec the user
        header("Location: ".ROOT."messages/read/". $URL[2]);
        die;

    }
    
}

// if a message wsa posted

if ($Error== "" && $_SERVER['REQUEST_METHOD'] == "POST") {
    
    
    $user_class = new User();
    if (is_array($user_class->get_user($URL[2]))) {
   
        $Error = $msg_class->send($_POST , $_FILES , $URL[2]);
        header("Location: ".ROOT."messages/read/". $URL[2]);
        // die;
    }else {
        $Error = "the requested user could not be fount!";
    }
   
}

?>

<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title> Messages | Mybook </title>
        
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

            #message_right{
                padding: 4px;
                font-size: 13px;
                display: flex;
                margin: 8px;
                width: 60%;
                float: right;
                border-radius: 10px;
                background-color: #eee;
                
            }

            #message_thread{
                padding: 4px;
                font-size: 13px;
                display: flex;
                margin: 8px;
                border-radius: 10px;
                background-color: #eee;
                position: relative;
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
                        <form action="" method="post" enctype="multipart/form-data">
                            <?php
                                if ($Error !="") {
                                    echo $Error;
                                }else{
                                    if (isset($URL[1]) && $URL[1] == "read") {
                                      

                                       echo " Chatting  With :  <br><br>";
                                       if (isset($URL[2]) && is_numeric($URL[2])) {
                                          
                                          $data = $msg_class->read($URL[2]);
                                          
                                          $user = new User();
                                          $ROW_friend = $user->get_user($URL[2]);
                                          include("user.php");?>
                                            <a href="<?=ROOT?>messages ">
                                                <input id="post_button" type="button" Value="All messages" style="width:auto; cursor:pointer; background-color:blue; margin-left:10px;">      
                                            </a>

                                            <?php
                                                if (is_array($data) and !empty($data)) { ?>
                                                    <a href="<?=ROOT?>delete_post/thread/<?=$data[0]['msgid']?>">
                                                    <input id="post_button" type="button" Value="Delete thread" style="width:auto; cursor:pointer; background-color:#b76440">      
                                                    </a><?php   
                                                }
                                          
                                            ?>
                 

                                          <br><br>
                                           <div>
                                                <?php
                                                   $user = new User();
                                                   
                                                   foreach ($data as $msg_row) {
                                                      //   show($msg_row);
                                                      $ROW_user = $user->get_user($msg_row['sender']);
                                                      if (i_own_content($ROW_user)) {
                                                        include "message_right.php";
                                                      }else {
                                                        include "message_left.php";
                                                      }
                                                      
                                                   }
                                                
                                                
                                                ?>
                                           </div>

                                            <div style="border: solid thin #aaa; padding: 10px; background-color: white;">
                                              
                                              <textarea name="message" placeholder="Write your messege here ?"></textarea>
                                              <input type="file" name="file" id="">
                                              <input id="post_button" type="submit" Value="sent">
                                              
                                              <br>
                                          
                                            </div><?php
                                        }else{
                                            echo "That user could not be found <br><br>";
                                        }





                                    }else
                                    if (isset($URL[1]) && $URL[1] == "new") {

                                        echo "Start New Messages With <br><br>";
                                        if (isset($URL[2]) && is_numeric($URL[2])) {
                                      
                                            $user = new User();
                                            $ROW_friend = $user->get_user($URL[2]);
                                            include("user.php");?>
                                            <br><br>
                                            <div style="border: solid thin #aaa; padding: 10px; background-color: white;">
                                                
                                                <textarea name="message" placeholder="Write your messege here ?"></textarea>
                                                <input type="file" name="file" id="">
                                                <input id="post_button" type="submit" Value="sent">
                                                
                                                <br>
                                            
                                            </div><?php
                                        }else{
                                            echo "That user could not be found <br><br>";
                                        }
                                        
                                    }else{
                                        echo "Messages <br><br>";
                                        $user = new User();
                                        $me = esc($_SESSION['mybook_userid']);

                                        
                                        $data = $msg_class->read_threads();

                                        if (is_array($data) and !empty($data)) {
                                            foreach ($data as $msg_row) {
                                                $myid = $msg_row['sender'] == $me ? $msg_row['receiver'] : $msg_row['sender'];
                                                $ROW_user= $user->get_user($myid);

                                                include("thread.php");
                                            }
                                        } else {
                                            echo "you have no message";
                                        }
                                        
                                        echo "<br style='clear:both;'>";
                                        

                                        
                                    }
                                    
                                }
                            ?>
                                 

                            <br>
                  
                        </form>
                        <br>
                    
                    </div>

                
                </div>

            </div>
            
        </div>

    </body>
	
</html>

