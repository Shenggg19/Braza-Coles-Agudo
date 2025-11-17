<?php
session_start();
if(isset($_SESSION['username'])){
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome to CRUD System</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            background-color: #f4f4f4;
            margin-top: 100px;
        }
        a {
            text-decoration: none;
            background: #1280f6ff;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }
        a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Welcome to the Web-Based CRUD System</h1>
    <p>Please <a href="login.php">Login</a> or <a href="register.php">Register</a></p>
</body>
</html>