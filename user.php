<?php 
if(!isset($_SESSION))
    session_start();

if(isset($_SESSION['user-type'])){

if($_SESSION['user-type']==0){

include 'header.php'; 
include 'connect.php';

$sql="select availableBalance from userTransaction where userid='$_SESSION[accountNo]' order by transactionDate desc";
$ava=mysqli_query($conn,$sql);
$ava=mysqli_fetch_row($ava);


$sql="select transactionAmount from userTransaction where userid='$_SESSION[accountNo]' and transactionType='credit' order by transactionDate desc limit 1";
$lc=mysqli_query($conn,$sql);
$lc=mysqli_fetch_row($lc);


$sql="select transactionAmount from userTransaction where userid='$_SESSION[accountNo]' and transactionType='debit' order by transactionDate desc";
$ld=mysqli_query($conn,$sql);
$ld=mysqli_fetch_row($ld);


?>


<style>
.dashboard {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 50px;
    flex-wrap: wrap;
}

.box {
    width: 250px;
    padding: 20px;
    border-radius: 10px;
    color: #fff;
    text-align: center;
    box-shadow: 0px 0px 10px gray;
}

.balance {
    background: #2ecc71;
}

.credit {
    background: #3498db;
}

.debit {
    background: #e74c3c;
}

.box h2 {
    margin-bottom: 10px;
}

.amount {
    font-size: 28px;
    font-weight: bold;
}

@media screen and (max-width: 768px) {
    .dashboard {
        margin-top: 25px;
        gap: 15px;
        padding: 0 5px;
    }

    .box {
        width: 100%;
        max-width: 340px;
    }

    .amount {
        font-size: 24px;
    }
}

@media screen and (max-width: 480px) {
    .dashboard {
        margin-top: 15px;
        gap: 12px;
    }

    .box {
        max-width: none;
        padding: 16px;
    }

    .box h2 {
        font-size: 18px;
    }

    .amount {
        font-size: 22px;
    }
}
</style>

<div class="dashboard">

    <!-- Available Balance -->
    <div class="box balance">
        <h2>Available Balance</h2>
        <div class="amount">
            <?php echo "Rs".($ava[0] ?? 0); ?>
        </div>
    </div>

    <!-- Credit Amount -->
    <div class="box credit">
        <h2>Credit Amount</h2>
        <div class="amount"><?php echo "+₹".($lc[0] ?? 0); ?></div>
    </div>

    
    <div class="box debit">
        <h2>Debit Amount</h2>
        <div class="amount"><?php echo "-₹".($ld[0] ?? 0); ?></div>
    </div>

</div>

<?php 
include 'footer.php';

}
else{
    header("location:admin.php");
}
}
else{

header("location:login.php");

}
?>