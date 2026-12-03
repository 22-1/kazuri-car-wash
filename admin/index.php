<?php
session_start();
include('includes/config.php');
if(isset($_POST['login']))
{
$uname=$_POST['username'];
$password=md5($_POST['password']);
$sql ="SELECT UserName,Password FROM admin WHERE UserName=:uname and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':uname', $uname, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0)
{
$_SESSION['alogin']=$_POST['username'];
echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
} else{
	
	echo "<script>alert('Invalid Details');</script>";

}

}

?>

<!DOCTYPE HTML>
<html>
<head>
<title>KCWMS | Admin Sign in</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Bootstrap Core CSS -->
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<!-- Custom CSS -->
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="css/morris.css" type="text/css"/>
<!-- Graph CSS -->
<link href="css/font-awesome.css" rel="stylesheet">
<link rel="stylesheet" href="css/jquery-ui.css"> 
<!-- jQuery -->
<script src="js/jquery-2.1.4.min.js"></script>
<!-- //jQuery -->
<link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css'/>
<link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
<!-- lined-icons -->
<link rel="stylesheet" href="css/icon-font.min.css" type='text/css' />
<!-- //lined-icons -->
</head> 
<style>
      
		body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background-image: url(../img/cws.jpg);
    background-size: cover;  /* Ensures the whole image fits without cropping */
    background-position: center;  
    background-repeat: no-repeat;  /* Prevents repeating */
    /* background-color: #f4f4f4; Optional: Set a background color in case of empty space */
}


       

.@keyframes borderAnimation {
    0% { box-shadow: 0 0 20px red; }
    25% { box-shadow: 0 0 20px blue; }
    50% { box-shadow: 0 0 20px green; }
    75% { box-shadow: 0 0 20px yellow; }
    100% { box-shadow: 0 0 20px red; }
}

.main-wthree {
    border: 50px solid transparent; /* Increased border thickness */
    padding: 15px;
    background-color: white; /* Ensure white background */
    box-shadow: 0px 0px 20px red; /* Increased glow effect */
    border-radius: 10px;
    text-align: center;
    width: 500px;
    color: green;
    height: auto;
    min-height: 80px;
    animation: borderAnimation 10s infinite linear;
}






        h2 {
            margin-bottom: 20px;
        }
        .input-group {
            width: 100%;
            margin-bottom: 15px;
        }
        .input-group label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .login-w3 input {
            width: 100%;
            padding: 10px;
            background:#27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .login-w3 input:hover {
            background:black;
        }
        .back {
            margin-top: 10px;
        }
        .back a {
            text-decoration: none;
            color:#27ae60;
        }
    </style>
</head>
<body>
    <div class="main-wthree">
        <h2>Sign In</h2>
        <form method="post">
            <div class="input-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="login-w3">
                <input type="submit" name="login" value="Sign In">
            </div>
        </form>
        <div class="back">
            <a href="../index.php">Home</a>
        </div>
    </div>
</body>
</html>