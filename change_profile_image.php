<?php
include 'classes/autoload.php';



// authentification de l'utilisateur
$login = new login();
$user_data = $login->check_login($_SESSION['mybook_userid']);


// envoi des fichiers
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // verification de l'envoi
   if (isset($_FILES['file']) and $_FILES['file']['error']==0) {
        if ($_FILES['file']['type'] == 'image/jpeg') {
            $allowed_size = (1024*1024) *7;
            if ($_FILES['file']['size'] < $allowed_size) {

                $folder = 'uploads/'.$user_data['userid'].'/';

                // creation du dossier ou seront stoke nos images
                if (!file_exists($folder)) {
                    mkdir($folder,0777,true);
                }

                $image = new Image();

                $filename = $folder . $image->generate_filename(15) . ".jpg";
                move_uploaded_file($_FILES['file']['tmp_name'] , $filename);
            
                // on verif si l'utilisateur change sa photo de profile ou couverture
                $change = "profile";
                if (isset($URL[1])) {
                    $change = $URL[1];
                }

                
                if ($change == "cover") {
                    /* on verifier s'il existe une photo de couverture et on supprime 
                       avec la fonction unlink, on redimension la nouvelle photo de couverture 
                       avec la fonction crop_image 
                    */
                    if (file_exists(filename: $user_data['cover_image'])) {
                       unlink(filename: $user_data['cover_image']);
                    }
                    $image->resize_image($filename,$filename,1500,1500);
                }else {
                    /* on verifier s'il existe une photo de profile et on supprime 
                        avec la fonction unlink , on redimension la nouvelle photo de profile
                        avec la fonction crop_image
                    */
                    if (file_exists($user_data['profile_image'])) {
                        unlink($user_data['profile_image']);
                    }
                    $image->resize_image($filename,$filename,1500,1500);

                }

                if (file_exists($filename)) {

                    $DB = new Database();
                    $userid = $user_data['userid'];
                    
                    if ($change=="cover") {
                        $query = "UPDATE users SET cover_image = '$filename' WHERE userid='$userid'";
                        $_POST['is_cover_image'] = 1;
                    }else {
                        $query = "UPDATE users SET profile_image = '$filename' WHERE userid='$userid'";
                        $_POST['is_profile_image'] = 1;
                    }

                    $result =$DB->save($query);
        
                    // create post du post
                    $post = new Posts();
                    $post->create_post($user_data['userid'] , $_POST , $filename);
                    if ($result) {

                        header("Location: ".ROOT."profile");
                        die;
                    }else{
                        echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
                            echo "the following errors occurents: <br><br> ";
                            echo "une erreur s'est produit";
                        echo "</div>";
                    }
                }
            }else {
                echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
                    echo "the following errors occurents: <br><br> ";
                    echo "la taille de votre image doit etre inferieur a 3Mo";
                echo "</div>";
            }
        }else {
            echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
                echo "the following errors occurents: <br><br> ";
                echo "veuillez choisire une image au format jpeg";
            echo "</div>";
        }
               
    
    }else {
        echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
            echo "the following errors occurents: <br><br> ";
            echo "une erreur s'est produit lors de l'envoi du fichier";
        echo "</div>";
    }
}

?>

<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title>Change image | Mybook </title>
        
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
                       <form action="<?=ROOT?>change_profile_image/<?=$URL[1]?>" method="post" enctype="multipart/form-data">
                            <input type="file" name="file">
                            <input id="post_button" type="submit" Value="Change">
                       </form>
                        <br><br><br>
                        <div style="text-align:center;">
                            <?php
                                if (isset($URL[1]) and ($URL[1]== "cover")) {
                                    $change = "cover";
                                    echo "<img src=\"".ROOT."$user_data[cover_image]\" alt=\"\" srcset=\"\" style=\"max-width:500px;\">";
                                }else {
                                    echo "<img src=\"".ROOT."$user_data[profile_image]\" alt=\"\" srcset=\"\" style=\"max-width:500px;\">";
                                }

                            ?>
                            
                        </div>
                    </div>
                
                </div>

            </div>
            
        </div>

    </body>
	
</html>

