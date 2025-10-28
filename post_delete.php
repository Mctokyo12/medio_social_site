
<div id="post">
    <?php
        $image = "images/user_male.jpg";
        if ($ROW_user['gender'] == "Female") {
            $image = "images/user_female.jpg";
        }
        
        if (file_exists($ROW_user['profile_image'])) {
            $image = $image_class->get_thumb_profile($user_data['profile_image']);
        }
     
    
    ?>
    <div>
        <img src="<?=ROOT.$image?>" style="width: 75px; margin-right: 5px; border-radius: 50%;">
    </div>
    <div style="width:100%;">
        <div style="font-weight: bold; color: #405d9b;"> 
            <?=htmlspecialchars($ROW_user['first_name'])." ".htmlspecialchars($ROW_user['last_name'])?> 
            <?php
                $pronouns = "his";
                if ($ROW['is_profile_image'] == 1) {

                    if ($ROW_user['gender']=='Female') {
                       $pronouns = "her";
                    }
                    echo "<span style=\"font-weight:normal; color:#aaa;\"> updated $pronouns profile image </span>";
                }

                if ($ROW['is_cover_image'] == 1) {

                    if ($ROW_user['gender']=='Female') {
                       $pronouns = "her";
                    }
                    echo "<span style=\"font-weight:normal; color:#aaa;\"> updated $pronouns cover image </span>";
                }


            ?>
        </div>
            <?=htmlspecialchars($ROW['post'])?> 
            <br><br>
            <?php
                if (file_exists($ROW['image'])) {
                    $post_image = ROOT.$image_class->get_thumb_post($ROW['image']);
       
                    echo "<img src=\"$post_image\" style=\"width: 80%; \">";
                }
            ?>
        <br/>

    </div>
</div>