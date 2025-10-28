<?php

// require_once 'connect.php';

class Signup 
{
    private $error = "";
    public function evaluate($data) {
        
        foreach ($data as $key => $value) {
            if (empty($value)) {
                $this->error = $this->error . $key . " is empty <br>";
            }

            if ($key=="email") {
                if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/" , $value)) {
                    $this->error = $this->error . " invalid email address <br>";
                }
            }

            if ($key=="first_name") {
                if (is_numeric($value)) {
                    $this->error = $this->error . " first name cant by a number <br>";
                }
                if (strstr($value , " ")) {
                    $this->error = $this->error . " first name cant has a space <br>";
                 
                }
            }
            
            if ($key=="last_name") {

                if (is_numeric($value)) {
                    $this->error = $this->error . " last name cant by a number <br>";
                }

                if (strstr($value , " ")) {
                    $this->error = $this->error . " last name cant has a spacer <br>";
                 
                }

            }

        }
        $DB = new Database();
        // check tag name
        $data['tag_name'] = strtolower($data['first_name'].$data['last_name']);
        $sql = "SELECT id from users where tag_name = '$data[tag_name]'";
        $check = $DB->read($sql);
        while (is_array($check) and !empty($check)) {
            $data['tag_name'] = strtolower($data['first_name'].$data['last_name']).rand(0,9999);
            $sql = "SELECT id from users where tag_name = '$data[tag_name]'";
            $check = $DB->read($sql);

        }
        
        $data['userid'] = $this->created_userid();
        // check userid
        $sql = "SELECT id from users where userid = '$data[userid]'";
        $check = $DB->read($sql);
        while (is_array($check) and !empty($check)) {
            $data['userid'] = $this->created_userid();
            $sql = "SELECT id from users where userid = '$data[userid]'";
            $check = $DB->read($sql);

        }

        // check email
        $sql = "SELECT id from users where email = '$data[email]'";
        $check = $DB->read($sql);
        while (is_array($check) and !empty($check)) {
            $this->error = $this->error . "Another user is using you adress email <br>";

        }

        
        if($this->error == "") {
            $this->create_user($data);
        } else {
            return $this->error;
        }
        
    }
    
    public function create_user($data){
        

        $first_name  = ucfirst($data['first_name']);
        $last_name = ucfirst($data['last_name']);
        $gender = $data['gender'];
        $email = $data['email'];
        $password = $this->hash_text($data['password']);
        $userid  = $data['userid'];
        $tag_name = $data['tag_name']; 
        $url_address = strtolower($first_name) . "." .strtolower($last_name);
        
        $requet = "SELECT * from users Where userid = $userid";
        $DB = new Database();
        $result = $DB->read($requet);
        if (is_array($result) and !empty($result)) {
            echo "erreur de connection";
        }else {
            $query = "INSERT INTO users (userid , first_name , last_name , gender , email , password ,url_address , tag_name) VALUES ('$userid' , '$first_name' , '$last_name', '$gender' , '$email' , '$password' ,'$url_address','$tag_name')";
            $DB->save($query);
        }
        
        
     

      
    }

    private function hash_text($text)  {
        $text =  hash('sha1' ,$text);
        return $text;
    }
    private function created_userid()  {
        $lenght = rand(4 ,19);
        $number = "";
        for ($i=0; $i < $lenght; $i++) { 
            $new_rang = rand(0 ,9);
            $number = $number . $new_rang;
        }

        return $number;

    }
}

