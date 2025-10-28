<?php
  class Database
  {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $db = "mybook_db";

    public function connect()  {
        $connect = mysqli_connect($this->host , $this->username , $this->password , $this->db);
        return $connect;
    }
    public function read($query){

        $conn = $this->connect();
        $result = mysqli_query($conn , $query);
        
        if (!$result) {
            echo  $result;

            return false;
        }else {
            $data = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }

            

            return $data;

            
        }
    }

    public function save($query){

        $conn = $this->connect();
        $result = mysqli_query($conn , $query);

        if (!$result) {
            return false;
        }else {
            return true;
        }
    }
     
  }
  

