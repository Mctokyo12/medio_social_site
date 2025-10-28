<!-- top bar-->
 <?php
    $corner_image = "images/user_male.jpg";
   
    if (isset($USER)) {
        if (file_exists($USER['profile_image'])) {
            $image_class = new Image();
            $corner_image = $image_class->get_thumb_profile($USER['profile_image']);
        }else {
            if ($USER['gender'] == "Female" ) {
                $corner_image = "images/user_female.jpg";
            }
        }
        
    }
 ?>
<div id="blue_bar">
    <form action="search.php" method="get">
        <div style=" width: 800px; margin: auto; font-size: 30px;">
            <a href="<?=ROOT?>home" style="color:white; text-decoration:none;">Mybook</a>
             &nbsp &nbsp
        
                <input type="text" id="search_box" name="find" placeholder="Search for people">
            <?php

                if(isset($USER)){?>
            
                    <a href="<?=ROOT?>profile"><img src="<?= ROOT.$corner_image?>" style="width: 50px; border-radius: 50px; float: right;"></a>
                    <a href="<?=ROOT?>logout" style="font-size: 11px; float:right; margin:10px; color:white;">logout</a>
                    <span style="display:inline-block; position:relative;">
                      <a href="<?=ROOT?>notification" style="width:25px; font-size:14px; color:white; margin-top:15px;">Notification</a>
                       <?php
                            $notif = check_notificatio();
                            if ($notif == 0) {
                                $notif = "";
                            }
                            echo $notif;
                       ?>
                      <span></span>
                    </span>

                    
                    <a href="<?=ROOT?>messages">
                        <span style="position:relative; display:inline-block;">
                          <svg fill = "yellow" width="26" height="26" viewBox="0 0 24 24"><path d="M12 .02c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm6.99 6.98l-6.99 5.666-6.991-5.666h13.981zm.01 10h-14v-8.505l7 5.673 7-5.672v8.504z"/></svg>
                           <?php
                              $notif = check_messages();
                           ?>
                           <?php
                               if ($notif > 0) { ?> 
                                    <div style="background-color:red; color:white; position:absolute; right:-10px; top:0; width: 13px; height:13px; border-radius:50%; padding:4px; text-align:center;font-size:10px;">
                                        <?=$notif?>
                                    </div> <?php
                               }
                            ?>    
                        </span>
                    </a>
                    
                    
                    <?php
                }else {?>
                    <a href="<?=ROOT?>login" style="font-size: 14px; float:right; margin:10px; color:white;">login</a><?php
                    
                }
            ?>
                
        </div>
    </form> 
</div>