<div style=" min-height: 400px; width:100%;  background-color:white; text-align:center;"> 
  
  <div style="padding:20px; max-width:400px; display: inline-block;">
    <form  method="post">
      <?php
        $setting_class = new settings();
        $setting = $setting_class->get_settings($_SESSION['mybook_userid']);
        if (is_array($setting)) { ?>
  
          <h5>About Me : </h5>
          <div name="about" id="" class="textbox" style="height: 200px; border:none;" ><?=$setting['about']?></div>  <?php
   

        }
      ?>
   </form>

  </div>
        

        

</div> 