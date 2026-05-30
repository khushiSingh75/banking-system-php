<?php

session_start();

if(isset($_SESSION['user-type']))
{

    if($_SESSION['user-type']==1){
        
    include 'adminheader.php';
    include 'connect.php';

    $sql="select * from student where isActive=1";
    $info=mysqli_query($conn,$sql);
    
?>
<!-- Main Content -->
<div style="margin-left:220px; padding:20px; width:100%; background:#ecf0f1; min-height:100vh;">

    <h2 style="text-align:center; margin-bottom:20px;">Account Approval</h2>

    <table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0px 0px 5px gray;">

        <!-- Table Header -->
        <tr style="background:#2c3e50; color:white;">
            <th style="padding:10px; border:1px solid #ddd;">ID</th>
            <th style="padding:10px; border:1px solid #ddd;">Name</th>
            <th style="padding:10px; border:1px solid #ddd;">User Type</th>
            <th style="padding:10px; border:1px solid #ddd;">Permission</th>
        </tr>

        <?php
        while($row=mysqli_fetch_assoc($info)){
        ?>
        <tr style="text-align:center;">
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $row['id']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $row['name']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo ($row['isSuperUser'])? "<p class='active'>Admin</p>": "<p class='inactive'>User</p>"; ?></td>
            <td style="padding:10px; border:1px solid #ddd;">
                <!-- sending id and 1 to approveAdmin.php page -->
                <a href="approveAdmin.php?id=<?php echo$row['id'].'1' ?> " style="padding:5px 10px; background:#27ae60; color:white; text-decoration:none; border-radius:5px;">
                    Approve
                </a>
                &nbsp &nbsp &nbsp
                <a href="approveAdmin.php?id=<?php echo$row['id'].'0' ?> " style="padding:5px 10px; background:#e74c3c; color:white; text-decoration:none; border-radius:5px;">
                    Reject
                </a>
            </td>
        </tr>
        <?php
        } ?>
    </table>

</div>
<script>
    let active=document.getElementsByClassName('active');
    let inactive=document.getElementsByClassName('inactive');
    if(active){
        for(let i=0;i<active.length;i++){
            active[i].style.color="blue";
        }
    }

    if(inactive){
        for(let i=0;i<inactive.length;i++){
            inactive[i].style.color="black";
        }
    }
    
</script>

<?php


    }
    else
        header("location:user.php");
}
else
    header("location:login.php");

?>