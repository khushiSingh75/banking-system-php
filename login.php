<?php 
include 'connect.php'; 
include 'header.php'; 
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
    <h2>Login</h2>
    <input type="text" name='username' placeholder="Username/Email">
    <input type="password" name='pass' placeholder="Password">
    <input type="submit" value="Login">
</form>

<?php


if($_SERVER['REQUEST_METHOD']=='POST')
{

    $user=$_REQUEST['username'];
    $pass=$_REQUEST['pass'];

    $sql="select * from student where email='$user' or name='$user'";
    $store=mysqli_query($conn,$sql);

    if(mysqli_num_rows($store)>0){
        $credential=mysqli_fetch_row($store);

        // echo $_SESSION['accountNo'];
        // print_r($credential);

        if(password_verify($pass,$credential[3]) && $credential[4] == 1){

            if(!isset($_SESSION)){
                session_start();
            }
            $_SESSION['user-type']=$credential[5];
            $_SESSION['accountNo']=$credential[0];
            $_SESSION['username']=$credential[1];
            $_SESSION['email']=$credential[2];

            if($credential[5])
                header("location:admin.php");
            else
                header("location:user.php");
        }
        else
            echo "<p style='color:red;text-align:center;'>Incorrect password/in-active user</p>";
    }
    else {
        echo "<p style='color:red;text-align:center;'>User Not Found</p>";
    }
}
?>

<?php include 'footer.php'; ?>