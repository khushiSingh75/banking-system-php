<?php
if(!isset($_SESSION)) session_start();
if(isset($_SESSION['accountNo'])){

    if($_SESSION['user-type']==0){
        include 'header.php';
?>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" 
      style="background:#fff; padding:25px; width:300px; margin:50px auto; border-radius:10px; box-shadow:0px 0px 10px gray; text-align:center;">

    <h2 style="margin-bottom:15px;">Transaction</h2>

    <!-- <input type="text" name="id" placeholder="UserID" required><br> -->
    <!-- <input type="text" name="transid" placeholder="transactionID" required><br> -->
    <!-- <input type="text" name="type" placeholder="transaction type" required><br> -->
    <!-- <input type="text" name="avail" placeholder="available Balance" required><br> -->

    <label style="display:block; margin-bottom:8px; font-weight:bold;">
        Select Transaction Type
    </label>

    <select name="type" required
        style="width:100%; padding:10px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">
        
        <option value="">Select an option</option>
        <option value="credit">Credit</option>
        <option value="debit">Debit</option>
    </select>

    <input type="text" name="amount" placeholder="Transaction Amount" required
        style="width:100%; padding:10px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">

    <input type="submit" value="Submit"
        style="width:100%; padding:10px; background:#3498db; color:white; border:none; border-radius:5px; cursor:pointer;"
        onmouseover="this.style.background='#2980b9'"
        onmouseout="this.style.background='#3498db'">

</form>

<?php

include 'connect.php';

if($_SERVER['REQUEST_METHOD']=='POST'){

    $userid=$_SESSION['accountNo'];
    // $userid=$_REQUEST['id'];
    // $transid=$_REQUEST['transid'];
    $type=$_REQUEST['type'];
    // $avail=$_REQUEST['avail'];
    $amount=$_REQUEST['amount'];

    $transid="$type".rand(000,999);
    $sql="select availableBalance from userTransaction where userId='$_SESSION[accountNo]' order by transactionDate desc";
    $availBal=mysqli_query($conn,$sql);
    $availBal=mysqli_fetch_row($availBal);

    if($type=="credit"){
        $availBal[0]+=$amount;
    }
    elseif($type="debit"){
        $availBal[0]-=$amount;
    }

   $sql="insert into userTransaction(userId,availableBalance,transactionId,transactionType,transactionAmount)
   values('$userid','$availBal[0]','$transid','$type','$amount')";

   if(mysqli_query($conn,$sql))
    header("location:user.php");
   
   else
    echo "<p style='color:red'>Unable to insert</p>";
   
}
}
    else
        header("location:admin.php");
    
}
else
    header("location:login.php");

?>
