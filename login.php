<?php
    session_start();
    include "classes/login.php" ;
    include "classes/connect.php" ;
    
    $email = "";
    $password = "";


    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $login = new Login();
        $resulte =  $login->evaluate($_POST);
        if ($resulte != "") {
            echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
                echo "the following errors occurents: <br><br> ";
                echo $resulte;
            echo "</div>";    
        }else {
            header("Location: ".ROOT."profile");
            die;
        }

        $email =$_POST['email']; 
        $password =$_POST['password'];     

    }
 
 

?>



<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title> Mybook | Log in </title>
        
	</head>
        <style>
            #bar{
                height: 100px; 
                background-color: #3c5a99;
                color: #d9dfeb;
                padding: 4px;
                }

            #signup_button{
                background-color: #42b72a;
                width: 100px;
                text-align: center;
                padding: 4px;
                border-radius: 4px;
                float: right;
            }

            #login_bar{
                background-color: white; 
                width: 800px; 
                margin: auto; 
                font-weight: bold;
				margin-top: 50px;
                padding: 10px;
                padding-top: 50px;
                text-align: center;
            }
            
            #text{
                height: 20px;
                width: 300px;
                border-radius: 4px;
                border: solid 1px #ccc;
                padding: 14px;

            }
            #button{
                height: 40px;
                width: 330px;
                border-radius: 4px;
                border: none;
                background-color: #3c5a99;
                color: white;
            }

     


        </style>
	<body style="font-family: Tahoma; background-color: #e9ebee;"> 
  
        <div id="bar">
            <div style="font-size: 40px;">Mybook</div>
            <a href="<?=ROOT?>signup">
                <div id="signup_button">Sign Up</div>
            </a>
        </div>
        
        <div id="login_bar">
            Log in to Mybook <br/><br/>

            <form action="" method="post">
                <input name="email" value="<?=$email?>" type="text" id="text" placeholder="Email or Mobile Number"><br/><br/>
                <input name="password" value="<?=$password?>" type="password" id="text" placeholder="Password"><br/><br/>
            
                <input type="submit" id="button" value="Log in">
                <br/>  <br/>
            </form>
           
            <br/> <br/>
        </div>

    </body>
	
</html>