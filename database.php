<?php

class Database{
    public $conn=null;
    public $host="localhost";
    public $name="root";
    public $pass="";
    public $dbName="chetu";

    public function connect(){
        $this->conn=mysqli_connect($this->host,$this->name,$this->pass,$this->dbName);
        if(!$this->conn){
            die("Connection Error".mysqli_connect_error());
        }
        return $this->conn;
    }
}

?>