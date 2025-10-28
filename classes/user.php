<?php
class User{
    public function get_data($id)  {
        $query = "SELECT * FROM users WHERE userid = '$id' LIMIT 1";
        $DB = new Database();
        $result = $DB->read($query);

        if ($result) {
            $Row = $result[0];
            return $Row;
        }else {
            return false;
        }

    }
    public function get_user($id)  {
      
        $DB = new Database();
        $query = "SELECT * FROM users WHERE userid = '$id'";
        $result = $DB->read($query);
        if ($result) {
            $row = $result[0];
            return $row;
        }else {
            return false;
        }
        
    }

    public function get_friends($id) {
        $DB = new Database();
        $query = "SELECT * FROM users WHERE userid != '$id'";
        $result = $DB->read($query);
        if ($result) {
            return $result;
        }else {
            return false;
        }
    }

    public function get_following($id , $type){

        $DB = new Database();

        if (is_numeric($id)) {
            
            /**
            * on recuperer les differents likes des postes en fonction de leur id
            */
            $query = "SELECT following FROM likes WHERE type = '$type' && contentid = '$id' LIMIT 1";    
            $result =  $DB->read($query);
            // var_dump($result);

            // on verifier que le  tableaux existe 
            if (is_array($result) && !empty($result)) {
                /*on decode notre tableaux associative likes avec la fonction json_decode
                */
                $following = json_decode($result[0]['following'] , true);
                return $following;
            }

        }

        return false;
    }

    public function follower_us($id,$type,$mybook_userid) {

        $DB = new Database();
        
        /**
        * on recuperer les differents likes des postes en fonction de leur id
        */
        $query = "SELECT following FROM likes WHERE type = '$type' && contentid = '$mybook_userid' LIMIT 1";    
        $result =  $DB->read($query);
        
        // on verifier que le  tableaux existe 
        if (is_array($result) and !empty($result)) {
            /*on decode notre tableaux associative likes avec la fonction json_decode
                et on convertir la column
                userid du tableaux likes en un tableaux nommer userlis gras a la fonction
                array_column
            */
            // print_r($result);
            // die;
            // $userlis = "";
            $likes = json_decode($result[0]['following'] , true);
            $userlis = array_column($likes , 'userid'); 

            //  on verifier que l'id de l'utilisateur n'existe pas dans le tableaux
            if (!in_array($id , $userlis)) {

                $arr['userid'] = $id;
                $arr['date'] = date("y-m-d H:i:S");
                print_r($userlis);

                $likes[] = $arr;
                $likes_string = json_encode($likes);
                // on met ajout la column like
                $sql = "UPDATE likes SET following = '$likes_string' WHERE  type = '$type' and contentid = '$mybook_userid' LIMIT 1";    
                $result =  $DB->save($sql);
                
                $user = new User();
                $single_post = $user->get_user($id);
                //add notifications
                add_notification($_SESSION['mybook_userid'] , "follow" , $single_post);
    
              

            }else {
                // si l'id existe on retier l'id de l'utilisateur du tableaux associative likes
                //   avec la fonction unset et on met  ajout la column likes
                $key = array_search($id , $userlis);
                unset($likes[$key]);
                $likes_string = json_encode($likes);
                $sql = "UPDATE likes SET following = '$likes_string' WHERE  type = '$type' and contentid = '$mybook_userid' LIMIT 1";    
                $result =  $DB->save($sql);

            }
            

        }else {
            // dans le cas contraire le tableaux n'existe pas,  on sauvegade un like et encode gras 
            // a la fonction json_encode
            $arr['userid'] = $id;
            $arr['date'] = date("y-m-d H:i:S");
            $arr2[] = $arr;  
            $following = json_encode($arr2);

            $sql = "INSERT INTO likes (type , contentid ,following) VALUES ('$type' , '$mybook_userid' ,'$following')";    
            $result =  $DB->save($sql);

            $user = new User();
            $single_post = $user->get_user($id);
            //add notifications
            add_notification($_SESSION['mybook_userid'] , "follow" , $single_post);

        }


        
    
    }

}

