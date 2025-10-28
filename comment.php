
<div id="post">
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
            <a href="<?=ROOT?>profile/<?=$ROW['userid']?>">
                <?=htmlspecialchars($ROW_user['first_name'])." ".htmlspecialchars($ROW_user['last_name'])?> 
            </a>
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
            <?=check_tags($ROW['post'])?> 
            <br><br>
            <?php
                if (file_exists($ROW['image'])) {
                    $post_image = ROOT.$image_class->get_thumb_post($ROW['image']);
       
                    echo "<img src=\"$post_image\" style=\"width: 80%; \">";
                }
            ?>
        <br/><br/><br/>
        <?php 
            $likes = "";
            $likes = ( $ROW['likes'] > 0 ) ? '('. $ROW['likes'] .')' : "";
        ?>
        <a href="<?=ROOT?>like/post/<?=$ROW['postid']?>">Like<?=$likes?></a> . 
        <!-- <a href="single_post.php?id=<?=$ROW['postid']?>">Comment</a> .  -->
        <span style="color: #999;"><?=$time->get_time($ROW['date'])?></span>
    
        <?php
            if ($ROW['has_image']) {
                echo "<a href='".ROOT."image_view/$ROW[postid]'> ";
                echo " view full image ";
                echo   "</a>";
                
            }
            $Post = new Posts();
            if ($Post->i_own_posts($ROW['postid'] , $_SESSION['mybook_userid'])) { 

              echo
                "<a href=\"".ROOT."edit/$ROW[postid]\">edit</a>.";

            }

            if (i_own_content($ROW)) {
                echo" <a href=\"".ROOT."delete_post/$ROW[postid]\">delete</a>";
            }
        
        ?>

        <br>
        <!--pour les likes  -->
        <?php

            $i_likes = false;

            if (isset($_SESSION['mybook_userid'])) {
                $DB = new Database();

                $query = "SELECT likes FROM likes WHERE type = 'post' && contentid = '$ROW[postid]' LIMIT 1";    
                $result =  $DB->read($query);
                // var_dump($result);
    
                // on verifier si le tableaux n'est pas vide
                if (is_array($result) and !empty($result)) {

                    $likes = json_decode($result[0]['likes'] , true);
                    $userlis = array_column($likes , 'userid');

                    if (in_array($_SESSION['mybook_userid'] , $userlis)) {
                        $i_likes = true;
                    }
                }
            }
            
            if ($ROW['likes'] > 0) {
                
                echo "<a href='".ROOT."likes/post/$ROW[postid]'>";
                if ($ROW['likes'] == 1) {
                    if ($i_likes) {

                        echo "<span style='float:left;'> you  like this comment </span>";
                        
                    }else {
                        echo "<span style='float:left;'> 1 person like this comment </span>";
                        
                    }
                    
                }else {
                    if ($i_likes) {
                        $text = "others";
                        if ($ROW['likes']-1 == 1) {
                            $text = "other";
                        }
                        echo "<span style='float:left;'> you and ".($ROW['likes'] - 1)." $text people like this comment </span>";

                    }else {

                        echo "<span style='float:left;'>".$ROW['likes']."people like this comment </span>";
                        
                    }
                    
                }

                echo "</a>";
            }
    
        
        ?>
        

    </div>
</div>