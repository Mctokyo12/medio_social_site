
<div id="friends" style="display: inline-block; width:200px; background-color:#eee;">

    <?php

      $image = "images/user_male.jpg";
      if ($ROW_friend['gender'] == "Female") {
        $image = "images/user_female.jpg";
      }
      
      if (file_exists($ROW_friend['profile_image'])) {
        $image = $image_class->get_thumb_profile($ROW_friend['profile_image']);
      }
    ?>
    
    <a href="<?=ROOT?>profile/<?=$ROW_friend['userid']?>">
      <img id="friends_img" src="<?=ROOT.$image?>">
      <br>
      <?=$ROW_friend['first_name']." ".$ROW_friend['last_name']?>
      <br>

      <?php
        $online = "Last seen: <br> Unknown";
        if ($ROW_friend['online'] > 0 ) {
          $online = $ROW_friend['online'];
          $current_time = time();
          $thresh = 60 * 2; // 2 minute
          if (($current_time -$online) < $thresh ) {
            $online = "<span style='color:green'> Online </sapn>";
          }else{
            $online = "Last seen: <br>  ".(new Time())->get_time(date("Y-m-d H:i:s" , $online));
          }
        }
      ?>
      <span style="color:gray;font-size:12px; font-weight:normal;"> <?= $online?></span>

    </a>

</div>