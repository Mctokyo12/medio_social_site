<?php
    class Profile 
    {
        public function get_profile($id) {
            $id = addslashes($id);
            $query = "SELECT *  FROM users WHERE userid = '$id' ";
            $DB = new Database();
            return $DB->read($query);

        }
    }
    
