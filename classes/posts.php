<?php
class Posts 
{
    private $error = "";
    
    public function create_post($userid, $data ,$files){
        if (!empty($data['post']) || !empty($files['file']['name']) || isset($data['is_profile_image']) || isset($data['is_cover_image'])) {

            $myimage = "";
            $has_image = 0;
            $is_profile_image = 0;
            $is_cover_image = 0;

            if (isset($data['is_profile_image']) || isset($data['is_cover_image'])) {
                $myimage = $files;
                $has_image = 1;

                if (isset($data['is_profile_image'])) {
                    $is_profile_image = 1;
                }
                if (isset($data['is_cover_image'])) {
                    $is_cover_image = 1;
                }

            }else{
                if (!empty($files['file']['name'])) {

                    $folder = 'uploads/'.$userid.'/';

                    // creation du dossier ou seront stoke nos images
                    if (!file_exists($folder)) {
                        mkdir($folder,0777,true);
                        file_put_contents($folder ."index.php" , " "); // pour la protection de notre site
                    }
                    $allowed[] = "image/jpeg";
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
            }    
            $post = "";

            if (isset($data['post'])) {
                $post = addslashes($data['post']);
               
            }

            // add tagged users
            $tags = array(); 
            $tags = get_tags($post);
            $tags = json_encode($tags);

            $DB = new Database();
    
            if ($this->error =="") {
                $postid = $this->created_postid();
                $parent = 0;
                if (isset($data['parent']) and is_numeric($data['parent'])) {
                    $parent = $data['parent'];
                    $mypost = $this->get_one_posts($data['parent']);
                    if (is_array($mypost) and $mypost['userid'] != $userid) {

                        // follow this item
                        content_i_follow($userid , $mypost);
                        //add notifications
                        add_notification($_SESSION['mybook_userid'] , "comment" , $mypost);
                    }

                    $sql = "UPDATE posts set comments = comments + 1 WHERE postid = '$parent' LIMIT 1";
                    $DB->save($sql);
                }

                $request = "SELECT postid from posts where postid = $postid";
                $response = $DB->read($request);
                
                if ($userid == $postid ) {
                    $this->error.="error server";
                
                }else{

                
                    if (is_array($response) and !empty($response)) {
                        
                        $postid = $this->created_postid()."00000";
                    }else {
                        $postid = $this->created_postid();
                        $query = "INSERT INTO posts(postid , userid , post , image , has_image , is_profile_image , is_cover_image ,parent , tags) VALUES ('$postid' , '$userid' , '$post' ,'$myimage', '$has_image' , '$is_profile_image' ,'$is_cover_image' , '$parent','$tags')";
                        $DB->save($query);
                        // notify those that were tagged
                        tag($postid);
                    }

                    
                }
            }

        }else {
            $this->error .=  "please type something to post"; 
        }

        return $this->error;
    }

    public function edit_post( $data ,$files){
        if (!empty($data['post']) || !empty($files['file']['name'])) {

            $myimage = "";
            $has_image = 0;
            
            if (!empty($files['file']['name'])) {

                $folder = 'uploads/'.$data['postid'].'/';

                // creation du dossier ou seront stoke nos images
                if (!file_exists($folder)) {
                    mkdir($folder,0777,true);
                    file_put_contents($folder ."index.php" , " "); // pour la protection de notre site
                }

                $image = new Image();

                $myimage = $folder . $image->generate_filename(15) . ".jpg";
                move_uploaded_file($_FILES['file']['tmp_name'] , $myimage);

                $image->resize_image($myimage , $myimage , 1500 ,1500);
                $has_image = 1;

            }
         
            $post = "";

            if (isset($data['post'])) {
                $post = addslashes($data['post']);
            }

            $postid = addslashes($data['postid']);
            $query = "UPDATE posts SET post = '$post' , image = '$myimage' WHERE postid = '$postid' LIMIT 1";
            if ($has_image) {
                $query = "UPDATE posts SET post = '$post' , image = '$myimage' WHERE postid = '$postid' LIMIT 1";
                
            }else {
                $query = "UPDATE posts SET post = '$post' WHERE postid = '$postid' LIMIT 1";
            }
            // notify those that were tagged
            tag($postid , $post);
            $DB = new Database();
            $DB->save($query);

        }else {
            $this->error .=  "please type something to post"; 
        }

        return $this->error;
    }

    public function get_posts($id) {

        $page_number = 1;
        $page_number = (isset($_GET['page'])) ? (int) $_GET['page'] : 1 ;
        $page_number = ($page_number < 1) ? 1 : $page_number ;
        $limit = 10;
        $offset = ($page_number - 1)*$limit;

        $query = "SELECT * FROM posts WHERE parent = 0 and  userid = '$id'  ORDER BY id DESC LIMIT $limit OFFSET $offset";
        $DB = new Database();
        $result = $DB->read($query);
        if ($result) {
            return $result;
        }else {
            return false;
        }
    }

    public function get_comments($id) {
        
        $page_number = 1;
        $page_number = (isset($_GET['page'])) ? (int) $_GET['page'] : 1 ;
        $page_number = ($page_number < 1) ? 1 : $page_number ;
        $limit = 10;
        $offset = ($page_number - 1)*$limit;
        $query = "SELECT * FROM posts WHERE parent = '$id' ORDER BY id DESC LIMIT $limit OFFSET $offset";
        $DB = new Database();
        
        $result = $DB->read($query);
        
        if ($result) {
            return $result;
        }else {
            return false;
        }
    }

    public function get_one_posts($postid) {

        if (!is_numeric($postid)) {
            return false;
        }

        $query = "SELECT * FROM posts WHERE postid = '$postid' LIMIT 1";
        $DB = new Database();
        $result = $DB->read($query);

        if (is_array($result) && !empty($result)) {
            return $result[0];
        }
    }

    public function delete_one_posts($postid) {

        if (!is_numeric($postid)) {
            return false;
        }
        $one_post =  $this->get_one_posts($postid);

        $DB = new Database();
        $sql = "SELECT * FROM posts where postid = '$postid' LIMIT 1";
        $result = $DB->read($sql);
        
        if (is_array($result)) {

            if ($result[0]['parent'] > 0) {
                $parent = $result[0]['parent'];
                $sql = "UPDATE posts set comments = comments - 1 WHERE postid = '$parent' LIMIT 1";
                $DB->save($sql);
            }
        }
            
        $query = "DELETE FROM posts WHERE postid = '$postid' LIMIT 1";
        
        $DB->save($query);
        // delete any image an thumbnails
        if ($one_post['image'] != "" && file_exists(filename: $one_post['image'])) {
            unlink($one_post['image']);
       }

       if ($one_post['image'] !="" && file_exists(filename: $one_post['image']."_post_thum")) {
            unlink($one_post['image']."_post_thum");
        }

        if ($one_post['image'] !="" && file_exists(filename: $one_post['image']."_cover_thum")) {
            unlink($one_post['image']."_cover_thum");
        }

        // delete all comments
        $query = "DELETE FROM posts WHERE parent = '$postid'";
        $DB->save($query);
    
    }

    public function i_own_posts($postid ,$mybook_userid) {

        if (!is_numeric($postid)) {
            return false;
        }

        $query = "SELECT * FROM posts WHERE postid = '$postid' LIMIT 1";
        $DB = new Database();
        $result =  $DB->read($query);
        
        if (is_array($result)) {

            if ($result[0]['userid'] == $mybook_userid) {
                return true;
            }
        }

        return false;
    
    }
    public function get_likes($id , $type){

        $DB = new Database();

        if (is_numeric($id)) {
            
            /**
            * on recuperer les differents likes des postes en fonction de leur id
            */
            $query = "SELECT likes FROM likes WHERE type = '$type' && contentid = '$id' LIMIT 1";    
            $result =  $DB->read($query);
            // var_dump($result);

            // on verifier que le  tableaux existe 
            if (is_array($result) and !empty($result)) {
                /*on decode notre tableaux associative likes avec la fonction json_decode
                */
                $likes = json_decode($result[0]['likes'] , true);
                return $likes;
            }

        }

        return false;
    }

    public function like_post($id,$type,$mybook_userid) {

        $DB = new Database();
        
        /**
        * on recuperer les differents likes des postes en fonction de leur id
        */
        $query = "SELECT likes FROM likes WHERE type = '$type' && contentid = '$id' LIMIT 1";    
        $result =  $DB->read($query);
        
        // on verifier que le  tableaux existe 
        if (is_array($result) and !empty($result[0]['likes']) ) {
            /*on decode notre tableaux associative likes avec la fonction json_decode
                et on convertir la column
                userid du tableaux likes en un tableaux nommer userlis gras a la fonction
                array_column
            */
            $likes = json_decode($result[0]['likes'] , true);
            $userlis = array_column($likes , 'userid');

            //  on verifier que l'id de l'utilisateur n'existe pas dans le tableaux
            if (!in_array($mybook_userid , $userlis)) {

                $arr['userid'] = $mybook_userid;
                $arr['date'] = date("y-m-d H:i:S");

                $likes[] = $arr;
                $likes_string = json_encode($likes);
                // on met ajout la column like
                $sql = "UPDATE likes SET likes = '$likes_string' WHERE  type = '$type' and contentid = '$id' LIMIT 1";    
                $result =  $DB->save($sql);

                // ici on met ajoure les likes en fontion de les differents type de like (post ,user,comment) et en fonction de leurs id
                $sql = "UPDATE {$type}s set likes = likes+1 where {$type}id = '$id' LIMIT 1";
                $DB->save($sql);
                if ($type !="user") {
                    $Post = new Posts();
                    $single_post = $Post->get_one_posts($id);
                    //add notifications
                    add_notification($_SESSION['mybook_userid'] , "like" , $single_post);
                }
                

            }else {
                // si l'id existe on retier l'id de l'utilisateur du tableaux associative likes
                //   avec la fonction unset et on met  ajout la column likes
                $key = array_search($mybook_userid , $userlis);
                unset($likes[$key]);
                $likes_string = json_encode($likes);
                $sql = "UPDATE likes SET likes = '$likes_string' WHERE  type = '$type' and contentid = '$id' LIMIT 1";    
                $result =  $DB->save($sql);

                // ici on met  a jour les likes en fontion de les differents type de like (post ,user ,comment)  en fonction de leurs id
                $sql = "UPDATE {$type}s set likes = likes-1 where {$type}id = '$id' LIMIT 1";
                $DB->save($sql);

            }
            

        }else {
            // dans le cas contraire le tableaux n'existe pas,  on sauvegade un like et encode gras 
            // a la fonction json_encode
            $arr['userid'] = $mybook_userid;
            $arr['date'] = date("y-m-d H:i:S");
            $arr2[] = $arr;  
            $likes = json_encode($arr2);

            $sql = "INSERT INTO likes (type , contentid ,likes) VALUES ('$type' , '$id' ,'$likes')";    
            $result =  $DB->save($sql);

            // ici on met ajoure les likes en fontion de les differents type de like (post ,user ,comments) et  en fonction de leurs id
            $sql = "UPDATE {$type}s set likes = likes+1 where {$type}id = '$id' LIMIT 1";
            $DB->save($sql);

            if ($type !="user") {
                $Post = new Posts();
                $single_post = $Post->get_one_posts($id);
                //add notifications
                add_notification($_SESSION['mybook_userid'] , "like" , $single_post);
            }
        }
    
    }

    
    private function created_postid()  {
        $lenght = rand(4 ,19);
        $number = "";
        for ($i=0; $i < $lenght; $i++) { 
            $new_rang = rand(0 ,10);
            $number = $number . $new_rang;
        }

        return $number;

    }
}
