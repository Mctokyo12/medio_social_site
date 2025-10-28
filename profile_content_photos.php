<div style=" min-height: 400px; width:100%;  background-color:white; text-align:center;"> 
    <?php
      $DB = new Database();
      $query = "SELECT * FROM posts WHERE has_image = 1 and userid = $user_data[userid] ORDER BY id LIMIT 30";
      $image = $DB->read($query);
      $image_class = new Image();
      
      if (is_array($image) and !empty($image)) {
        foreach ($image as $key) { ?>
          <a href="<?=ROOT?>single_post/<?=$key['postid']?>">
            <img src="<?=ROOT.$image_class->get_thumb_post($key['image'])?>" alt="" srcset="" style="width:150px;margin-top:10px;">
          </a>  <?php
            
        }
      }else {
        echo " not image were found";
      }
    
    ?>
        

        

</div> 