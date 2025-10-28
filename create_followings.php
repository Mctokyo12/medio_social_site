<?php 
   $arr['userid'] = $mybook_userid;
    $arr['date'] = date("y-m-d H:i:S");
    $arr2[] = $arr;  
    $following = json_encode($arr2);

    $sql = "INSERT INTO likes (type , contentid ,following) VALUES ('$type' , '$mybook_userid' ,'$following')";    
    $result =  $DB->save($sql);