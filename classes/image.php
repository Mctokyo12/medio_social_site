<?php
class Image{
    
    /**
     * cette fonction permet generer un nom alleatoire pour nos fichiers redimension
     * @param mixed $length
     * @return string
     */
    public function generate_filename($length) {
        $array = [1,2,3,4,5,6,7,8,9,0,'a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];
        $text = "";
        for ($i=0; $i < $length; $i++) { 
            $ramdom = rand(0 , 61);
            $text.=$array[$ramdom];
        }
        return $text;
    }

    /**
     * *
     * @param mixed $orignal_file_name
     * @param mixed $crop_file_name
     * @param mixed $max_width
     * @param mixed $max_hieght
     * @return void
     * cette fonction permet de redimension un image 
     */
    public function crop_image($orignal_file_name, $crop_file_name , $max_width , $max_height)  {

        if (file_exists($orignal_file_name)) {
           
            $orignal_image = imagecreatefromjpeg($orignal_file_name);
            $orignal_width = imagesx($orignal_image);
            $orignal_height = imagesy($orignal_image);

            if ($orignal_height > $orignal_width) {
                // make width equal to max width
                $radio = $max_width / $orignal_width;
                $new_width = $max_width;
                $new_height = $orignal_height * $radio;

            }else {
                // make height equal to max height
                $radio = $max_height / $orignal_height;
                $new_height = $max_height;
                $new_width = $orignal_width * $radio;
            }

            // adjust incase max width and max height are differents
            if ($max_width!=$max_height) {

                if ($max_height > $max_width) {

                   if ($max_height > $new_height) {
                        $adjustement = $max_height/$new_height;
                   }else {
                        $adjustement = $new_height/$max_height;
                   }

                   $new_width = $new_width * $adjustement;
                   $new_height = $new_height * $adjustement;


                }else {

                    if ($max_width > $new_width) {
                        $adjustement = $max_width/$new_width;
                    }else {
                        $adjustement = $new_width/$max_width;
                    }

                   $new_width = $new_width * $adjustement;
                   $new_height = $new_height * $adjustement;
                    
                }
            }

            $new_image = imagecreatetruecolor($new_width , $new_height);

            imagecopyresampled($new_image , $orignal_image , 0 , 0 ,0 , 0, $new_width , $new_height, $orignal_width, $orignal_height);

            imagedestroy($orignal_image);

            if ($max_width!=$max_height) {

                if ($max_width > $max_height) {

                    $diff = $new_height - $max_height;

                    if ($diff < 0) {
                        $diff = $diff * -1;
                    }

                    $y = round($diff / 2);
                    $x = 0;
                }else {

                    $diff = $new_width - $max_height;

                    if ($diff<0) { 
                        $diff = $diff * -1;
                    }

                    $x = round($diff / 2);
                    $y = 0;
                }
                
            }else {
                if ($new_height > $new_width) {
                    $diff = $new_height - $new_width;
                    $y = round($diff / 2);
                    $x = 0;
                }else {
                    $diff = $new_width - $new_height;
                    $x = round($diff / 2);
                    $y = 0;
                }
            }
            
            $crop_new_image = imagecreatetruecolor($max_width , $max_height);

            imagecopyresampled($crop_new_image , $new_image , 0 , 0 ,$x , $y, $max_width , $max_height, $max_width, $max_height);
            imagedestroy($new_image);

            imagejpeg($crop_new_image, $crop_file_name , 90);
            imagedestroy($crop_new_image);



        }
        
    }

    /**
     * cette fonction permet de redimensionne l'image a sa taille d'origine 
     * @param mixed $orignal_file_name
     * @param mixed $resize_image
     * @param mixed $max_width
     * @param mixed $max_height
     * @return void
     */
    public function resize_image($orignal_file_name, $resize_image, $max_width , $max_height)  {

        if (file_exists($orignal_file_name)) {
           
            $orignal_image = imagecreatefromjpeg($orignal_file_name);
            $orignal_width = imagesx($orignal_image);
            $orignal_height = imagesy($orignal_image);

            if ($orignal_height > $orignal_width) {
                // make width equal to max width
                $radio = $max_width / $orignal_width;
                $new_width = $max_width;
                $new_height = $orignal_height * $radio;

            }else {
                // make height equal to max height
                $radio = $max_height / $orignal_height;
                $new_height = $max_height;
                $new_width = $orignal_width * $radio;
            }

            // adjust incase max width and max height are differents
            if ($max_width!=$max_height) {

                if ($max_height > $max_width) {

                   if ($max_height > $new_height) {
                        $adjustement = $max_height/$new_height;
                   }else {
                        $adjustement = $new_height/$max_height;
                   }

                   $new_width = $new_width * $adjustement;
                   $new_height = $new_height * $adjustement;


                }else {

                    if ($max_width > $new_width) {
                        $adjustement = $max_width/$new_width;
                    }else {
                        $adjustement = $new_width/$max_width;
                    }

                   $new_width = $new_width * $adjustement;
                   $new_height = $new_height * $adjustement;
                    
                }
            }

            $new_image = imagecreatetruecolor($new_width , $new_height);

            imagecopyresampled($new_image , $orignal_image , 0 , 0 ,0 , 0, $new_width , $new_height, $orignal_width, $orignal_height);

            imagedestroy($orignal_image);

            imagejpeg($new_image, $resize_image , 90);

            imagedestroy($new_image);



        }
        
    }
    // creater thumbnail for cover image
    public function get_thumb_cover($filename){

        $thumbnail = $filename."_cover_thum.jpg";

        if (file_exists($thumbnail)) {
            return $thumbnail;
        }

        $this->crop_image($filename , $thumbnail , 1366,488);

        if (file_exists($thumbnail)) {
            return $thumbnail;
        }else {
            return $filename;
        }
    }
    // creater thumbnail for profile image
    public function get_thumb_profile($filename){

        $thumbnail = $filename."_cover_thum.jpg";
        
        if (file_exists($thumbnail)) {
            return $thumbnail;
        }

        $this->crop_image($filename , $thumbnail , 600,600);

        if (file_exists($thumbnail)) {
            return $thumbnail;
        }else {
            return $filename;
        }
    }
    // creater thumbnail for post image
    public function get_thumb_post($filename){

        $thumbnail = $filename."_cover_thum.jpg";
        
        if (file_exists($thumbnail)) {
            return $thumbnail;
        }

        $this->crop_image($filename , $thumbnail , 600,600);

        if (file_exists($thumbnail)) {
            return $thumbnail;
        }else {
            return $filename;
        }
    }


}
