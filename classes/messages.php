<?php
class Messages
{
    private $error = "";
    public function send($data ,$files ,$receiver){
        if (!empty($data['message']) || !empty($files['file']['name']) ) {

            $myimage = "";
            $has_image = 0;
          

            if (!empty($files['file']['name'])) {

                $folder = 'uploads/'.$_SESSION['mybook_userid'].'/';

                // creation du dossier ou seront stoke nos images
                if (!file_exists($folder)) {
                    mkdir($folder,0777,true);
                    file_put_contents($folder ."index.php" , " "); // pour la protection de notre site
                }
                $allowed[] = "image/jpeg";
                $allowed[] = "application/pdf";

                if (in_array($files['file']['type'] , $allowed)) {

                    $image = new Image();

                    $myimage = $folder . $image->generate_filename(15) . ".jpg";
                    move_uploaded_file($files['file']['tmp_name'] , $myimage);

                    $image->resize_image($myimage , $myimage , 1500 ,1500);
                    $has_image = 1;

                }else {
                    $this->error = "The seleted image is not valid type only jpeg allowed";
                }
                
                

            }
            
            $message = "";

            if (isset($data['message'])) {
                $message = addslashes($data['message']);
               
            }

            // add tagged users
            $tags = array(); 
            $tags = get_tags($message);
            $tags = json_encode($tags);

             if (trim($message) == "" && $has_image== 0 ) {
                 $this->error .=  "please type something to send"; 
                
             }

            if ($this->error =="") {
                $DB = new Database();
                $msgid = $this->created_msgid(60);
                $sender = esc($_SESSION['mybook_userid']);
                $receiver=  esc($receiver);
                // check if thead exists
        
                $query = "SELECT  * FROM messages WHERE (sender = '$sender'  && receiver  = '$receiver' )  || (receiver= '$sender'  &&  sender  = '$receiver' ) limit 1"; 
                $data = $DB->read($query);
                if (is_array($data) && !empty($data)) {
                    $msgid = $data[0]['msgid'];
                }

                $file = $myimage;
              
                $query = "INSERT INTO messages (msgid , sender , receiver , message , file , tags) VALUES ('$msgid' , '$sender' , '$receiver' , \"$message\" , \"$file\" , \"$tags\")";
                
                $DB->save($query);
               
                // notify those that were tagged
                // tag($msgid);
                

                    
                
            }

        }else {
            $this->error .=  "please type something to send"; 
        }

        return $this->error;
    }

    public function read($userid)  {
        $DB = new Database();
        $me = esc($_SESSION['mybook_userid']);
        $userid = esc($userid);

        $query = "SELECT  * FROM messages WHERE ( (sender = '$me' && receiver ='$userid') && deleted_sender = 0 ) || ((receiver= '$me'  &&  sender  = '$userid' ) && deleted_receiver = 0 ) order by id desc limit 20"; 
        $data = $DB->read($query);
        if (is_array($data) and !empty($data)) {
            // set seen to 1
          
            $msgid = $data[0]['msgid'];
            $query = "UPDATE messages set seen = 1 where receiver = '$me' && msgid = '$msgid' ";

            $DB->save($query); 
            
            sort($data);
            
        }
        return $data;
       
    }

    
    public function read_threads()  {
        $DB = new Database();
        $me = esc($_SESSION['mybook_userid']);
        
        
        $query = "SELECT t1.* FROM messages t1 JOIN (SELECT id , msgid , MAX(date) mydate FROM messages WHERE ((sender = '$me'  and deleted_sender = 0) || (receiver ='$me' and deleted_receiver = 0)) GROUP BY msgid) t2 ON t1.msgid = t2.msgid and t2.mydate = t1.date GROUP BY msgid;"; 
        $data = $DB->read($query);
        if (is_array($data) and !empty($data)) {
            sort($data);
        }

        return $data;
       
    }


    public function read_one_thread($msgid)  {
        $DB = new Database();
        $me = esc($_SESSION['mybook_userid']);
        $msgid = esc($msgid);
        
        $query = "SELECT t1.* FROM messages t1 JOIN (SELECT id , msgid , MAX(date) mydate FROM messages WHERE (sender = '$me' || receiver ='$me') && msgid = '$msgid' GROUP BY msgid) t2 ON t1.msgid = t2.msgid and t2.mydate = t1.date GROUP BY msgid;"; 
        $data = $DB->read($query);
        if (is_array($data) and !empty($data)) {
            return $data[0];
        }

        return false;
       
    }

    public function read_one($userid)  {
        $DB = new Database();
        $me = esc($_SESSION['mybook_userid']);
        $userid = esc($userid);

        $query = "SELECT  * FROM messages WHERE ( sender = '$me'  || receiver= '$me' )  and id = '$userid' limit 1"; 
        $data = $DB->read($query);
        if (is_array($data) and !empty($data)) {
          return $data[0];
            
        }

        return false;


       
    }


    public function delete_one($userid)  {
        $DB = new Database();
        $me = esc($_SESSION['mybook_userid']);
        $userid = esc($userid);

        $query = "SELECT  * FROM messages WHERE ( sender = '$me'  || receiver= '$me' )  and id = '$userid' limit 1"; 
        $data = $DB->read($query);
        if (is_array($data) and !empty($data)) {
            $data = $data[0];
            if ($data['sender']==$me) {
                $query = "UPDATE messages set deleted_sender = 1 where  id = '$userid' limit 1";
            }else{
                $query = "UPDATE messages set deleted_receiver = 1 where  id = '$userid' limit 1";
            }
          
            $DB->save($query);
            
        }


       
    }

    public function delete_one_thread($userid)  {
        $DB = new Database();
        $me = esc($_SESSION['mybook_userid']);
        $userid = esc($userid);

        $query = "SELECT  * FROM messages WHERE (sender = '$me'  || receiver= '$me' )  and msgid = '$userid' "; 
        $data = $DB->read($query);
        if (is_array($data) and !empty($data)) {
            foreach ($data as $row) {
                $myid = $row['id'];
                if ($row['sender']==$me) {
                    $query = "UPDATE messages set deleted_sender = 1 where  id = '$myid' limit 1";
                }else{
                    $query = "UPDATE messages set deleted_receiver = 1 where  id = '$myid' limit 1";
                }

               $DB->save($query);

            }
     
            
        }

        return false ;


       
    }


    private function created_msgid($length) {
        $array = [1,2,3,4,5,6,7,8,9,0,'a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z' ,'-','_'];
        $text = "";
        $length =rand(4 , $length);
        for ($i=0; $i < $length; $i++) { 
            $ramdom = rand(0 , 63);
            $text.=$array[$ramdom];
        }
        return $text;
    }
}
