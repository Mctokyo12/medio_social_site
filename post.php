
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
            <a href="<?=ROOT?>profile/=<?=$ROW['userid']?>">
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
                    $post_image = $image_class->get_thumb_post($ROW['image']);
                    echo '<a href="'.ROOT.'single_post/'.$ROW['postid'].'">';
                    echo "<img src='".ROOT.$post_image."' style=\"width: 80%; \">";
                    echo "</a>" ;
                }
            ?>
        <br/><br/><br/>
        <?php 
            $likes = "";
            $likes = ( $ROW['likes'] > 0 ) ? '('. $ROW['likes'] .')' : "";
        ?>
        <a href="<?=ROOT?>like/post/<?=$ROW['postid']?>" name="like" onclick="like_post(event)">Like<?=$likes?></a> . 
        <?php
            $comments = "";
            if ($ROW['comments'] > 0) {
                $comments = "(". $ROW['comments'] . ")";
            }
            $time = new Time();
            
        
        ?>

        <a href="<?=ROOT?>single_post/<?=$ROW['postid']?>">Comment <?=$comments?></a> . 
        <span style="color: #999;"><?= $time->get_time($ROW['date'])?></span>
    
        <?php
            if ($ROW['has_image']) {
                echo "<a href='".ROOT."image_view/$ROW[postid]'> ";
                echo " view full image ";
                echo   "</a>";
                
            }
            $Post = new Posts();
            if ($Post->i_own_posts($ROW['postid'] , $_SESSION['mybook_userid'])) { 

              echo
                "<span style=\"color: #999; float:right;\">

                    <a href=\"".ROOT."edit/$ROW[postid]\">edit</a>.
                    <a href=\"".ROOT."delete_post/$ROW[postid]\">delete</a>

                </span>";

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

            echo "<a id='info_$ROW[postid]' href='".ROOT."likes/post/$ROW[postid]'>";
            
            if ($ROW['likes'] > 0) {
                
                if ($ROW['likes'] == 1) {
                    if ($i_likes) {

                        echo "<span style='float:left;'> you  like this post </span>";
                        
                    }else {
                        echo "<span style='float:left;'> 1 person like this post </span>";
                        
                    }
                    
                }else {
                    if ($i_likes) {
                        $text = "others";
                        if ($ROW['likes']-1 == 1) {
                            $text = "other";
                        }
                        echo "<span style='float:left;'> you and ".($ROW['likes'] - 1)." $text people like this post </span>";

                    }else {

                        echo "<span style='float:left;'>".$ROW['likes']."people like this post </span>";
                        
                    }
                    
                }

            }
            echo "</a>";

    
        
        ?>
        

    </div>
</div>

<script type="text/javascript">
 
    function ajax_send(data, element) {
       
  
        let ajax = new XMLHttpRequest();    

        ajax.addEventListener("readystatechange" , ()=>{
            if (ajax.readyState==4 && ajax.status == 200) {
                response(ajax.responseText , element)
            }
        })
       
        ajax.open("post" , "<?=ROOT?>ajax.php" , true)
         
        ajax.send(data)
    }

    function response(result , element) {
        console.log(result);
        
        if (result !="") {
            var obj = JSON.parse(result);
            if (typeof obj.action !="undefined") {
                if (obj.action == "like_post") {
                    let likes = "";
                    if (typeof obj.likes !="undefined") {
                        likes = ( parseInt(obj.likes) > 0 ) ? 'like('+ obj.likes +')' : "like";
                        element.innerHTML = likes;
                    }
                    if (typeof obj.info !="undefined") {
                        let info =document.getElementById(obj.id)
                        info.innerHTML = obj.info
                    }
                }
            }
            
            
        } 
        
    }


    function like_post(e) {
        e.preventDefault();
        let link = e.target.href;
        let data = {}
        data.link =link;
        data.action = "like_post";
        data =JSON.stringify(data);
        ajax_send(data , e.target)

    }

</script>