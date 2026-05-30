<?php
session_start();
if(!isset($_SESSION['accountNo'])){
    header("location:logout.php");
    exit();
}

if($_SESSION['user-type']==0){
    header("location:user.php");
    exit();
}

include 'adminHeader.php';
include 'connect.php';

$sql="select * from usertransaction";
$info=mysqli_query($conn,$sql);

?>

<div style="margin-left:220px; padding:20px; width:80%; background:#ecf0f1; min-height:100vh;">

    <h2 style="text-align:center; margin-bottom:20px;">Show Transaction</h2>

    <table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0px 0px 5px gray;">

        <!-- Table Header -->
        <tr style="background:#2c3e50; color:white;">
            <th style="padding:10px; border:1px solid #ddd;">User ID</th>
            <th style="padding:10px; border:1px solid #ddd;">User Name</th>
            <th style="padding:10px; border:1px solid #ddd;">Transaction ID</th>
            <th style="padding:10px; border:1px solid #ddd;">Available Balance</th>
            <th style="padding:10px; border:1px solid #ddd;">Transaction Type</th>
            <th style="padding:10px; border:1px solid #ddd;">Amount</th>
            <th style="padding:10px; border:1px solid #ddd;">Date</th>
        </tr>

        <?php

        while($row=mysqli_fetch_assoc($info))
        {
            $sql="select name from student where id='$row[userId]'";
            $stu=mysqli_fetch_assoc(mysqli_query($conn,$sql));
        ?>
        <tr style="text-align:center;">
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $row['userId']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $stu['name']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $row['transactionId']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $row['availableBalance']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $row['transactionType']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $row['transactionAmount']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $row['transactionDate']; ?></td>
        </tr>
        <?php
        } ?>
    </table>

</div>