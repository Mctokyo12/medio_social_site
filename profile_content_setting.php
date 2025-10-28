<div style=" min-height: 400px; width:100%;  background-color:white; text-align:center;"> 
  
  <div style="padding:20px; max-width:400px; display: inline-block;">
    <form  method="post">
      <?php
        $setting_class = new settings();
        $setting = $setting_class->get_settings($_SESSION['mybook_userid']);
        if (is_array($setting)) { ?>
      
          <input type="text"  id="" class="textbox" name="first_name" placeholder="First name" value="<?=$setting['first_name']?>">
          <input type="text"  id="" class="textbox" name="last_name" placeholder="Last name"  value="<?=$setting['last_name']?>">
          
          <select name="gender"  id="" class="textbox" style="padding:20px;" >
            <option ><?=$setting['gender']?></option>
            <option >Male</option>
            <option >Female</option>
          </select>

          <input type="text"  id="" class="textbox" name="email" placeholder="Email"  value="<?=$setting['email']?>">
          <input type="password"  id="" class="textbox" name="password" placeholder="Password"  value="<?=$setting['password']?>">
          <input type="password"  id="" class="textbox" name="password2" placeholder="Password"  value="<?=$setting['password']?>">
          <h5>About Me : </h5><br>
          <textarea name="about" id="" class="textbox" style="height: 200px;" ><?=$setting['about']?></textarea>  
          <input type="submit" value="Save" id="post_button"><?php

        }
      ?>
   </form>

  </div>
        

        

</div> 