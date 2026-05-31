<?php
session_start();

$timeout = 600; // 600 seconds = 10 minutes

if(isset($_SESSION['LAST_ACTIVITY'])){

    if(time() - $_SESSION['LAST_ACTIVITY'] > $timeout){

        session_unset();
        session_destroy();

        header("Location: login.php?timeout=1");
        exit();
    }
}

$_SESSION['LAST_ACTIVITY'] = time();

if(!isset($_SESSION['admin'])){

    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<a href="logout.php"
style="
display:block;
padding:10px;
background:none;
color:black;
text-decoration:block;
text-align:right;
border-radius:5px;
margin-top:1px;
font-weight: bold;
">
Logout
</a>

<head>

<title>Card Sale System</title>

<style>


body{
    margin:0;
    padding:0;
    font-family:Arial;
    background:#f4f6f9;
}


.header{
    background:#007bff;
    color:white;
    padding:20px;
    text-align:center;
    font-size:32px;
    font-weight:bold;
    box-shadow:0 2px 10px rgba(0,0,0,0.2);
}

.container{
    width:500px;
    background:white;
    margin:60px auto;
    padding:40px;
    border-radius:12px;
    box-shadow:0 0 20px rgba(0,0,0,0.1);
}

.welcome{
    text-align:center;
    margin-bottom:30px;
    font-weight: bold;
}

.welcome h2{
    margin:0;
    color:#333;
    font-size: 30px;
    font-weight: bold;
    padding: 10px;
}

.welcome p{
    color:red;
    font-size: 20px;
}

.menu-btn{
    display:block;
    width:100%;
    text-decoration:none;
    text-align:center;
    padding:18px;
    margin-top:20px;
    border-radius:8px;
    font-size:18px;
    font-weight:bold;
    transition:0.3s;
}

.entry-btn{
    background:#007bff;
    color:white;
}

.entry-btn:hover{
    background:#0056b3;
}

.report-btn{
    background:#28a745;
    color:white;
}

.report-btn:hover{
    background:#1e7e34;
}

.footer{
    text-align:center;
    margin-top:50px;
    color:#1e5e87;
    font-size:18px;
    font-weight: bold;
}

</style>

</head>

<body>

<div class="header">
    Card Sale Management System
</div>

<div class="container">

<div class="welcome">
    <div style="text-align:center;margin-bottom:20px;">

    <img src="/card-sale-system/assets/logo.png"
     alt="Link Ayurveda"
     style="width:220px;height:auto;">
</div>

<h2 style="text-align:center;">
    Card Sale Management System
</h2>


<h2>Link Ayurveda Osusala</h2>

<p>
Card Sale Data Entry & Reporting System
</p>

</div>

<a href="data-entry.php" class="menu-btn entry-btn">
    Data Entry
</a>

<a href="reports.php" class="menu-btn report-btn">
    Reports
</a>

<a href="rate-settings.php" class="menu-btn report-btn">
    Rate Settings
</a>

<div class="footer">

All Right Reserved By Krishantha

</div>

</div>

</body>
</html>