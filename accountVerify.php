<?php
include 'connect.php';
session_start();

//name

if(isset($_POST['account'])){

    $account=$_REQUEST['account'];

    $sql="select name, id from student where id='$account' and isActive=1";
    $result=mysqli_query($conn, $sql);
    $data=mysqli_fetch_assoc($result);

    if($data)
    {
        if($_SESSION['accountNo']==$data['id'])
            echo "Same account not allowed";
        else
            echo $data['name'];

    }
    else
        echo "Account not found";
    
}
?>