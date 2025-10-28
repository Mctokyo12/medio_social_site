<?php
class login 
{
    private $error = "";
    public function evaluate($data){

      $email = addslashes($data['email']);
      $password = addslashes($data['password']);


      $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
      $DB = new Database();
      $resul =  $DB->read($query);
      
      if ($resul) {
        $row = $resul[0];
        if ($this->hash_text($password) == $row["password"]) {
            $_SESSION['mybook_userid'] = $row['userid'];
        }else {
           $this->error .= "wrong password or email <br>";
        }

      }else {
        $this->error .= " wrong password or email  <br>";
      }

      return $this->error;
      
    }

    private function hash_text($text)  {
      $text =  hash('sha1' ,$text);
      return $text;
    }

    public function check_login($id , $redirect = true)  {

      if (is_numeric($id)){

        $query = "SELECT * FROM users WHERE userid = '$id' LIMIT 1";
        $DB = new Database();
        $resul =  $DB->read($query);

        if ($resul) {
          $user_data = $resul[0];
          return $user_data;

        }else {
          if ($redirect) {
            header("Location: ".ROOT." login");
            die;
          }else {
            
            $_SESSION['mybook_userid'] = 0;
          }
          
        }

      }else {

        if ($redirect) {
          header("Location: ".ROOT." login");
          die;
        }else {
          $_SESSION['mybook_userid'] = 0;
        }

      }

      
    
    }
}
