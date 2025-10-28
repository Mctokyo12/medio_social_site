
<!--- below cover area-->
<div style="display: flex;">   
        
    <!--- friends area-->
    <div style=" min-height: 400px; flex: 1;"> 
        
        <div id="friends_bar">
            
            Following<br>  
            <?php
                if ($friends) {
                    foreach ($friends as $friend) {
                        $ROW_friend = $user->get_user($friend['userid']);
                        include "user.php";
                    }
                }else {
                    echo "<div>pas d'amies</div>";
                }
                
            ?>


        </div>

    </div>
        
    <!--- posts area-->
    <div style=" min-height: 400px; flex: 2.5; padding: 20px; padding-right: 0px;"> 

        <div style="border: solid thin #aaa; padding: 10px; background-color: white;">
            <form  method="post" enctype="multipart/form-data">
                <textarea name="post" placeholder="What's on your mind?"></textarea>
                <input type="file" name="file" id="">
                <input id="post_button" type="submit" Value="Post">
            </form>
            
            <br>
        
        </div>

        <!-- posts-->
        <div id="post_bar">

            <?php
                if ($posts) {
                    
                    foreach ($posts as $ROW) {
                        $user = new User();
                        $ROW_user = $user->get_user($ROW['userid']);
                        include "post.php";
                    }


                }

                // get url 
                $pg = pagination_link();

            ?>
            <a href="<?=$pg['prev_page']?>">
                <input type="button" id="post_button" value="Prev page" style="float: left; width:150px">
            </a>
            <a href="<?=$pg['next_page']?>">
                <input type="button" id="post_button" value="next page" style="float: right; width:150px">
            </a>

        </div>
       
    
    </div>  

</div>  