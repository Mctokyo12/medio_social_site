
<div style=" min-height: 400px; width:100%;  background-color:white; text-align:center;"> 
    
  <?php
    $post_class = new Posts();
    $user_class = new User();
    $followers = $post_class->get_likes($user_data['userid'] , "user");
    
    if (is_array($followers) and !empty($followers)) {

      foreach ($followers as $key) { 
        $ROW_friend = $user_class->get_user($key['userid']);
        include "user.php";
      }

    }else {
      echo " not followers were found";
    } 
    
  ?>

</div> 