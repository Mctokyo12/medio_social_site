<?php
class settings 
{
  /**
   * cette fonction retourne les information  de confidentialite de l'utilisateur 
   * @param mixed $id
   * @return array|bool|null
   */
  public function get_settings($id)  {
    $sql = "SELECT * FROM users WHERE userid='$id' LIMIT 1";
    $DB = new Database();
    $resul = $DB->read($sql);
    if (is_array($resul)) {
        return $resul[0];
        
    }

  }  

  /**
   * cette fonction permet de mettre ajour les information 
   * de l'utilisateur dans la BD  
   * @param mixed $data
   * @param mixed $id
   * @return void
   */

  public function save_setting ($data ,$id)  {
    $DB = new Database();
    $password = $data['password'];
    if (strlen($password) < 30) {
      if ($data['password'] == $data["password2"]) {
        $data['password'] = hash("sha1" , $password);
      }else{
        unset($data["password"]);
      }
    }
    // echo $data["gender"];

    unset($data['password2']);
    $sql = "UPDATE users set ";
    foreach ($data as $key => $value) {
      # code...
      $sql.= $key." = '".$value." ',";
    }
    $sql = trim($sql , ",");
    $sql.=" WHERE userid ='$id' LIMIT 1";
    
   
    $DB->save($sql);

  }
}
