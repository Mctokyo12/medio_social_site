<?php

function pagination_link()  {

    $arr['next_page'] = "";
    $arr['prev_page'] = "";
    // $url = "http://".$_SERVER['SERVER_NAME'] . $_SERVER['SCRIPT_NAME'];
    $url = ROOT.$_GET['url'];
    $num = 0;
    $url .= "?";
    
    $page_number = 1;
    $page_number = (isset($_GET['page'])) ? (int) $_GET['page'] : 1 ;
    $page_number = ($page_number < 1) ? 1 : $page_number ;

    $next_page_link = $url;
    $prev_page_link = $url;
    $page_found = false;

    foreach ($_GET as $key => $value) {
        if ($key == 'url') {
            continue;
        }
        $num++;
    
        if ($num==1) {

            if ($key == 'page') {
                $next_page_link .= $key ."=" .($page_number+1);
                $prev_page_link .= $key ."=" .($page_number-1);
                $page_found = true;
            }else{
                $next_page_link .= $key."=".$value;
                $prev_page_link .= $key."=".$value;

                
            }
           
        }else{

            if ($key == 'page') {
                $next_page_link .= $key ."=" .($page_number+1);
                $prev_page_link .= $key ."=" .($page_number-1);
                $page_found = true;
            } else {
                
                $next_page_link .= "&". $key. "=" . $value;
                $prev_page_link .= "&". $key. "=" . $value;
                

                
            }
            
        }
        
        
    }

    $arr['next_page'] = $next_page_link;
    $arr['prev_page'] = $prev_page_link;

    if (!$page_found) {
        $arr['next_page'] = $next_page_link . "&page=2";
        $arr['prev_page'] = $prev_page_link . "&page=1";
    }

    return $arr;
}

function i_own_content($row)  {
    $myid = $_SESSION['mybook_userid'];
    // profile
    if (isset($row['gender']) && $myid == $row['userid']) {
        return true;
    }

    // message
    if (isset($row['sender']) && $myid == $row['sender']) {
        return true;
    }

    // comments and posts
    if (isset($row['postid'])) {

        if ($myid == $row['userid']) {
          return true;
            
        }else {

            $Post = new Posts();
            $one_post = $Post->get_one_posts($row['parent']);

            if ($myid == $one_post['userid']) {
                return true;  
            }
        }
    }

    return false;
}

function tag($postid , $new_post_text = "")  {
    $DB = new Database();
    $sql = "SELECT * FROM posts WHERE postid = '$postid' LIMIT 1 ";
    $mypost = $DB->read($sql);
    if (is_array($mypost) and !empty($mypost)) {
        $mypost = $mypost[0];
        if ($new_post_text !="") {
            $old_post = $mypost;
            $mypost['post']  = $new_post_text;
        }
        $tags = get_tags($mypost['post']);
        foreach ($tags as $tag) {
            $sql = "SELECT * FROM users WHERE tag_name = '$tag' LIMIT 1 ";
            $tagged_user =  $DB->read($sql);
            if (is_array($tagged_user)) {
                $tagged_user = $tagged_user[0];
                if ($new_post_text !="") {
                    
                    $old_tags  = get_tags($old_post['post']);
                    if (!in_array($tagged_user['tag_name'] , $old_tags)) {
                        add_notification($_SESSION['mybook_userid'] , 'tag' ,$mypost,$tagged_user['userid']);
                    }

                }else {
                    // tag
                    add_notification($_SESSION['mybook_userid'] , 'tag' ,$mypost,$tagged_user['userid']);

                }
                

                
            }
            
        }
    }
}

function add_notification($userid , $activity , $row, $tagged_user= "")  {
    $row = (object) $row;
    $userid = esc($userid);
    $activity = esc($activity);
    $content_owner = $row->userid;
    if ($tagged_user != "") {
        $content_owner = $tagged_user;
        
    }
    $date = date("Y-m-d H:i:s");
    $contentid = 0;
    $content_type= "";

    if (isset($row->postid)) {
        $contentid = $row->postid;
        $content_type= "post";

        if ($row->parent > 0) {
            $content_type= "comment";
        }

    }

    if (isset($row->gender)) {
        $content_type= "profile";
        $contentid = $row->userid;
    } 
 

    $query = "INSERT INTO notifications (userid,activity,content_owner,date,contentid,content_type) VALUES 
    ('$userid','$activity','$content_owner','$date','$contentid','$content_type')"; 
    $DB = new Database();
    $DB->save($query);
}

function content_i_follow($userid , $row)  {
    $row = (object)$row;
    $userid = esc($userid);
    $date = date("Y-m-d H:i:S");
    $contentid = 0;
    $content_type= "";

    if (isset($row->postid)) {
        $contentid = $row->postid;
        $content_type= "post";

        if ($row->parent > 0) {
            $content_type= "comment";
        }

    }

    if (isset($row->gender)) {
        $content_type= "profile";
    } 

    $query = "INSERT INTO content_i_follow (userid,date,contentid,content_type) VALUES 
    ('$userid','$date','$contentid','$content_type')"; 
    $DB = new Database();
    $DB->save($query);
}

function esc($value)  {
    return addslashes($value);
}

function notification_seen($id)  {

    $notification_id = addslashes($id);
    $userid = $_SESSION['mybook_userid'];
    $DB = new Database();
    
    $query = "SELECT * FROM notification_seen WHERE userid='$userid' && notification_id = '$notification_id' ";
    $check =  $DB->read($query);

    if (is_array($check) and empty($check)) {
        $query = "INSERT INTO notification_seen (userid,notification_id) VALUES  ('$userid','$notification_id')"; 
        $DB->save($query);
        
    }
   

}


function check_notificatio()  {
    $number = 0;
    $userid = $_SESSION['mybook_userid'];
    $DB = new Database();
    
    $follow = array();
    // check item follow
    $sql = "SELECT * FROM content_i_follow WHERE disable = 0 && userid= '$userid' limit 100";
    $i_follow = $DB->read($sql);

    if (is_array($i_follow) and !empty($i_follow)) {
        $follow =  array_column($i_follow , "contentid");
    }
    
    if ( count($follow) > 0) {
        $str = "'". implode("','" , $follow)."'";
        $query = "SELECT * FROM notifications WHERE (userid != '$userid' && content_owner='$userid') || (contentid in ($str) )  ORDER BY id DESC LiMIT 30 ";
        
    }else {
        $query = "SELECT * FROM notifications WHERE userid != '$userid' &&  content_owner='$userid'  ORDER BY id DESC LiMIT 30 ";
        
    }
    $data = $DB->read($query); 

    
    if (is_array($data) and !empty($data)) {

        foreach ($data as $row) {
            
            $query = "SELECT * FROM notification_seen WHERE userid='$userid' && notification_id = '$row[id]' ";
            $check =  $DB->read($query);

            if (is_array($check) and empty($check)) {
                
                $number++;
                
            }
        }
        
    }
    

    return $number;
}

function check_tags($text)  {
    $str = "";
    $DB = new Database();

    $words = explode(" " , $text);
    if (is_array($words) and count($words) > 0) {
        
        foreach ($words as $word) {
            if (preg_match("/@[a-zA-Z_0-9\Q,.\E]+/" ,$word )) {

                $word = trim($word , "@");
                $word =trim($word , ",");
                $tag_name = esc(trim($word , "."));

                $query = "SELECT * FROM users WHERE tag_name='$tag_name' LIMIT 1";
                $user_row =  $DB->read($query);
                if (is_array($user_row) and !empty($user_row)) {
                    $user_row = $user_row[0];
                    $str .= "<a href='".ROOT."profile/$user_row[userid]'> @" . $word ." </a>";
                }else{
                    $str.= htmlspecialchars($word) ." ";
                }

            }else {
                $str.= htmlspecialchars($word )." ";
            }
        }
    }

    if ($str !="") {
        return $str;
    }

    return htmlspecialchars($text);
    
}


function get_tags($text)  {
    
    $tag = array();
    $DB = new Database();
    $words = explode(" " , $text);

    if (is_array($words) and count($words) > 0) {
        
        foreach ($words as $word) {
            if (preg_match("/@[a-zA-Z_0-9\Q,.\E]+/" ,$word )) {

                $word = trim($word , "@");
                $word =trim($word , ",");
                $tag_name = esc(trim($word , "."));

                $query = "SELECT * FROM users WHERE tag_name='$tag_name' LIMIT 1";
                $user_row =  $DB->read($query);
                if (is_array($user_row) and !empty($user_row)) {
                    $tag[] = $word;
                }

            }
        }
    }

    return $tag;
    
}
if (isset($_SESSION['mybook_userid'])) {
    set_online($_SESSION['mybook_userid']);
    
}
function set_online($id)  {
    
    if (!is_numeric($id)) {
        return;
    }
    $online = time(); 
    $query = "UPDATE users set online = '$online' Where userid = '$id' limit 1 ";
    $DB = new Database();
    $DB->save($query);

}

function show($data) {
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

$URL = split_url2();
function split_url2() {
    $url = isset($_GET['url']) ? $_GET['url'] : "index";
    $url = explode("/" ,filter_var(trim($url , "/") , FILTER_SANITIZE_URL));
    return $url;
}
function split_url_from_string($str) {
    $url = isset($str) ? $str : "index";
    $url = explode("/" ,filter_var(trim($url , "/") , FILTER_SANITIZE_URL));
    return $url;
}

function check_messages()  {
    $DB = new Database();
    $me = esc($_SESSION['mybook_userid']);


    $query = "SELECT  * FROM messages WHERE (receiver= '$me' && deleted_receiver = 0 && seen = 0)  limit 100"; 
    $data = $DB->read($query);
    if (is_array($data) and !empty($data)) { 
        return count($data);
    }
    return 0;
   
}
 
function check_seen_thread($msgid): int  {
    $DB = new Database();
    $me = esc($_SESSION['mybook_userid']);


    $query = "SELECT  * FROM messages WHERE (receiver= '$me' && deleted_receiver = 0 && seen = 0 &&  msgid = '$msgid ' )  limit 100"; 
    $data = $DB->read($query);
    if (is_array($data) and !empty($data)) { 
        return count($data);
    }
    return 0;
   
}