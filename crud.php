<?php
include_once "Dbconfig.php";

class crud{
    private $conn;
 
    public function __construct() {
        $this->conn =  getdbconnection();

        var_dump($this-> conn);
    }
}




?>