<?php
class Student{
    public $id=null;
    public $name=null;
    public $email=null;
    public $mobile=null;
    public $conn=null;
    public $table=null;

    public function __construct($db){
        $this->conn=$db;
    }
    public function create(){
        $sql="insert into $this->table(name,email,mobile) values('$this->name','$this->email','$this->mobile')";
        if(mysqli_query($this->conn,$sql)){
            header("location:read.php");
        }
        else{
            echo "Data not added";
        }
    }
    public function read(){
        $sql="select * from $this->table";
        $res=mysqli_query($this->conn,$sql);
        return $res;
    }
    public function delete(){
        $sql="delete from $this->table where id='$this->id'";
        mysqli_query($this->conn,$sql);
    }
    public function edit(){
        $sql="select * from $this->table where id='$this->id'";
        $res=mysqli_query($this->conn,$sql);
        return $res;
    }
    public function update(){
        $sql="update $this->table set name='$this->name',email='$this->email',mobile='$this->mobile' where id='$this->id'";
        if(mysqli_query($this->conn,$sql)){
            header("location:read.php");
        }
        else{
            echo "Data not Updated";
        }
    }
    public function isValidEmail(){
        return filter_var($this->email, FILTER_VALIDATE_EMAIL);
    }
    public function isValidName(){
        return preg_match("/^[a-zA-Z ]+$/", $this->name);
    }
}

?>