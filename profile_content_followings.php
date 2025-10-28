
<div style=" min-height: 400px; width:100%;  background-color:white; text-align:center;"> 
    
  <?php
    $post_class = new Posts();
    $user_class = new User();
    $following = $user_class->get_following($user_data['userid'] , "user");
    
    if (is_array($following) and !empty($following)) {

      foreach ($following as $key) { 
        $ROW_friend = $user_class->get_user($key['userid']);
        include "user.php";
      }

    }else {
      echo " this user inst following anyone";
    }
    
  ?>

</div> 