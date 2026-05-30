<?php

include 'connect.php';


$id=$_REQUEST['id'];//id+1/0

// last diigit-1/0 approve or reject
$status=$id[-1];

//last digit chod kr baki ka no. humari id hai ussi ko extract krre hai $update me
$update=substr($id,0,strlen($id)-1);

$sql="update student set isSuperUser='$status' where id='$update'";
// echo "$update";
// echo "$status";

if(mysqli_query($conn,$sql)){
    header("location:adminManagement.php");
}

?>