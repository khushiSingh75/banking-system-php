<?php

if(!isset($_SESSION))
    session_start();

if(isset($_SESSION['user-type']))
{
    //user-type==1 ka mtlb isSuperUser
    if($_SESSION['user-type']==1){
        include "adminheader.php";
?>

<!-- Main Content Area -->
<div style="margin-left:220px; padding:20px; width:100%; background:#ecf0f1; min-height:100vh;">

    <!-- Topbar -->
    <div style="background:#fff; padding:10px 20px; box-shadow:0px 0px 5px gray; margin-bottom:20px;">
        <h3 style="margin:0;">Welcome Admin</h3>
    </div>
</div>

<?php
    }
    //agar superuser nhi hai mtlb normal user
    else{
        header("location:user.php");
    }
}
//agar usertype set hi nhi hai mtlb user login nhi hai toh usko login.php pr bhej do
else{
    header("location:login.php");
}

?>