
<div id="message_left">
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
       
                    echo "<img src=\"$post_image\" style=\"width: 80%; \">";
                }
            ?>
        <br/><br/><br/>
        <span style="color: #999;"><?=$time->get_time($msg_row['date'])?></span>
    
        <?php
            if ( file_exists($msg_row['file'])) {
                echo "<a href='".ROOT."image_view/msg/$msg_row[id]'> ";
                echo " view full image ";
                echo   "</a>";
                
            }
            $Post = new Posts();

            
            echo" <a href=\"".ROOT."delete_post/msg/$msg_row[id]\">delete</a>";
            
        
        ?>

       <br>
      

    </div>
</div>