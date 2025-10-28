<?php
$color = '#eee';
if (check_seen_thread($msg_row['msgid']) > 0) {
   $color = "#f7e5e5";
}


?>
<div id="message_thread" style="background-color: <?=$color?>">
    <?php
        $image = "images/user_male.jpg";
        if ($ROW_user['gender'] == "Female") {
            $image = "images/user_female.jpg";
        }
        
        if (file_exists($ROW_user['profile_image'])) {
            $image = $image_class->get_thumb_profile($ROW_user['profile_image']);
        }
     
    
    ?>
    <div>
        <img src="<?=ROOT.$image?>" style="width: 75px; margin-right: 5px; border-radius: 50%;">
    </div>
    <div style="width:100%;">
        <div style="font-weight: bold; color: #405d9b;"> 
            <a href="<?=ROOT?>profile/<?=$ROW_user['userid']?>">
                <?=htmlspecialchars($ROW_user['first_name'])." ".htmlspecialchars($ROW_user['last_name'])?> 
            </a>
            <?php
               
            ?>
        </div>
            <?=check_tags($msg_row['message'])?> 
            <?php
                if (file_exists($msg_row['file'])) {
                    $post_image = ROOT.$image_class->get_thumb_post($msg_row['file']);
       
                    echo "<img src=\"$post_image\" style=\"width: 40px; \">";
                }
            ?>
        <br/><br/><br/>
        <span style="color: #999;"><?=$time->get_time($msg_row['date'])?></span>

       <br>
    </div>
    <a href="<?=ROOT?>messages/read/<?=$myid?>">
        <div style="cursor:pointer; border-top-right-radius:50%; border-bottom-right-radius:50%; background-color:#78d9d0; height: 90%; width:50px; position:absolute; right: 10px;top: 4px;">
            <svg  fill= "white" style="position: absolute; left:50%; top:50%; transform:translate(-50% , -50%) " width="24" height="24" viewBox="0 0 24 24"><path d="M7.33 24l-2.83-2.829 9.339-9.175-9.339-9.167 2.83-2.829 12.17 11.996z"/></svg>
        </div>
    </a>
</div>