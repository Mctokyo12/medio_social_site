<?php

    include "classes/signup.php" ;
    include "classes/connect.php" ;

    $first_name = "";
    $last_name = "";
    $gender = "";
    $email = "";
    $password = "";

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $Signup = new Signup();
        $resulte =  $Signup->evaluate($_POST);
        if ($resulte != "") {
            echo " <br> <div style=\"font-size: 12px; color:white; background-color:grey; text-align:center;\">";
                echo "the following errors occurents: <br><br> ";
                echo $resulte;
            echo "</div>";    
        }else {
            header("Location: ".ROOT."login");
            die;
        }

        $first_name =$_POST['first_name'];
        $last_name =$_POST['last_name'];
        $gender =$_POST['gender'];
        $email =$_POST['email'];     
    }
 
 

?>


<!DOCTYPE html>
<html lang="en" >
	<head> 
		<title> Mybook | Sign Up </title>
        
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
                margin-top: 15px;
                font-weight: bold;
                padding: 10px;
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
                height: 30px;
                width: 330px;
                border-radius: 4px;
                border: none;
                background-color: #3c5a99;
                color: white;
            }

            #Gender{
                height: 50px; 
                width: 330px; 
                border-radius: 4px;
                border: solid 1px #ccc;
                padding: 14px;

            }
          


        </style>
        
	<body style="font-family: Tahoma; background-color: #e9ebee;"> 
  
        <div id="bar">
            <div style="font-size: 40px;">Mybook</div>
            <a href="login.php">
                <div style= "float:right;"id="signup_button">Log in</div>
            </a>
        </div>
        
        <div id="login_bar">
            Sign Up to Mybook <br/><br/>
			
			<form method="post" action=""> 

				<input type="text" value ="<?= $first_name?>"  id="text" name="first_name" placeholder="First Name"><br/><br/>
				<input type="text"  value ="<?= $last_name?>"  id="text" name="last_name" placeholder="Last Name"><br/><br/>
				<span style="font-weight: normal;"> Gender: </span> <br/>
				<select id="Gender" name="gender" >
                    <option><?= $gender?></option>
					<option>Male</option> 
					<option>Female </option> 
				</select>
				<br/>  <br/>
				<input type="text" value ="<?= $email?>" id="text" name="email" placeholder="Email or Mobile Number"><br/><br/>
				<input type="password"  name="password" id="text" placeholder="Password"><br/><br/>
				<input type="password" name="password1" id="text" placeholder="Retype Password"><br/><br/>
			   
			   
				<input type="submit" id="button" value="Sign Up">
          
			</form>
        </div>

    </body>
	
</html>