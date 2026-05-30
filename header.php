<?php 
if(!isset($_SESSION))
    session_start();
if(!isset($_SESSION['accountNo'])){

?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Bank App</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;

            /* 🔥 Important */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            background: #2c3e50;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .logo {
            color: #fff;
            font-size: 20px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            margin-left: 15px;
            padding: 8px 15px;
            background: #3498db;
            border-radius: 5px;
        }

        .container {
            padding: 20px;

            /* 🔥 This pushes footer down */
            flex: 1;
        }

        @media screen and (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: stretch;
            }

            .logo {
                text-align: center;
                font-size: 18px;
            }

            .nav-links {
                justify-content: center;
            }

            .nav-links a {
                margin-left: 0;
                font-size: 14px;
                padding: 8px 12px;
            }

            .container {
                padding: 15px 12px;
            }
        }

        @media screen and (max-width: 480px) {
            .navbar {
                padding: 12px 10px;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
            }

            .nav-links a {
                display: block;
                text-align: center;
                width: 100%;
                box-sizing: border-box;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">💰 MyBank</div>
    <div class="nav-links">
        <a href="login.php">Login</a>
        <a href="signup.php">Register</a>
    </div>
</div>

<div class="container">


<?php } else{ ?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Bank App</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;

            /* 🔥 Important */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            background: #2c3e50;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .logo {
            color: #fff;
            font-size: 20px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            margin-left: 15px;
            padding: 8px 15px;
            background: #3498db;
            border-radius: 5px;
        }

        .navbar-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .user-name {
            color: #ecf0f1;
            font-size: 15px;
            white-space: nowrap;
        }

        .container {
            padding: 20px;

            /* 🔥 This pushes footer down */
            flex: 1;
        }

        @media screen and (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: stretch;
            }

            .logo {
                text-align: center;
                font-size: 18px;
            }

            .navbar-right {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .user-name {
                text-align: right;
                font-size: 14px;
            }

            .nav-links {
                justify-content: center;
            }

            .nav-links a {
                margin-left: 0;
                font-size: 14px;
                padding: 8px 12px;
            }

            .container {
                padding: 15px 12px;
            }
        }

        @media screen and (max-width: 480px) {
            .navbar {
                padding: 12px 10px;
            }

            .user-name {
                text-align: center;
                white-space: normal;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
            }

            .nav-links a {
                display: block;
                text-align: center;
                width: 100%;
                box-sizing: border-box;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">💰 MyBank</div>
    <div class="navbar-right">
        <div class="nav-links">
        <a href="userTransaction.php">Perform Transaction</a>
        <a href="withdraw.php">Withdraw Money</a>
        <a href="deposite.php">Deposite Money</a>
        <a href="transfer.php">Transfer Money</a>
        <a href="logout.php">Logout</a>
        </div>
        <span class="user-name">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </div>
</div>

<div class="container">

<?php } ?>