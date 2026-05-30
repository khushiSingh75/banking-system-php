<?php
if(!isset($_SESSION)) session_start();
if(isset($_SESSION['user-type'])){
    if($_SESSION['user-type']==0){

include "header.php";
include "connect.php";
?>
<style>
form {
    background: #fff;
    padding: 20px;
    width: 300px;
    margin: auto;
    border-radius: 10px;
    box-shadow: 0px 0px 10px gray;
}

input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
}

input[type="submit"] {
    background: #2980b9;
    color: white;
    border: none;
    cursor: pointer;
}
</style>

<form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <h2>Withdraw Money</h2>
    <input type="text" name='id' value="<?php echo $_SESSION['accountNo']; ?>">
    <input type="number" name='amount' placeholder="Enter Amount">
    <input type="submit" placeholder="Withdraw">
</form>


<?php

if($_SERVER['REQUEST_METHOD']=='POST')
{

    $amount=$_REQUEST['amount'];
    $sql="select availableBalance from userTransaction where userId='$_SESSION[accountNo]' order by transactionDate desc ";
    $data=mysqli_fetch_assoc(mysqli_query($conn,$sql));

    if($amount<$data['availableBalance']){
        $updatedBalance=$data['availableBalance']-$amount;
        $transId='debit'.rand(111,999);
        $sql="insert into userTransaction(userId,transactionId,transactionType,availableBalance,transactionAmount) 
        values('$_SESSION[accountNo]','$transId','debit','$updatedBalance','$amount')";
        mysqli_query($conn,$sql);
        header("location:user.php");
    }
    else{
        echo "Insufficient data";
    }
}

}
else{
    header("location:admin.php");
}
}
else{
    header("location:login.php");
}
?>