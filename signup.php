<?php include 'connect.php'; ?>
<?php include 'header.php'; ?>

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
    background: #27ae60;
    color: white;
    border: none;
    cursor: pointer;
}
</style>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" >
    <h2>Signup</h2>
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="pass" placeholder="Password" required>
    <input type="password" name="retype" placeholder="Retype Password" required>
    <input type="submit" value="Signup">
</form>

<?php
    if($_SERVER['REQUEST_METHOD']=='POST'){

        $user=$_REQUEST['name'];
        $email=$_REQUEST['email'];
        $pass=$_REQUEST['pass'];
        $retype=$_REQUEST['retype'];

        if($pass==$retype){

            $hashPassword=password_hash($pass,PASSWORD_DEFAULT);
            $sql="insert into student(name,email,password) values('$user','$email','$hashPassword')";
            if(mysqli_query($conn,$sql))
                header("location:login.php");
            else
                echo "<p style='color:red;text-align:center;'>Not inserted</p>";
        }
        else{
            echo "<p style='color:red;text-align:center;'>Retype your password</p>";
        }
    }
?> 

<?php include 'footer.php'; ?>