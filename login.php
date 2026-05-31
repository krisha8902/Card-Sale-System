<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE username='$username'
            AND password='$password'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $_SESSION['admin'] = $username;

        header("Location:index.php");
        exit();

    }else{

        $error = "Invalid Username or Password";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}

.login-box{
    width:400px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
}

button{
    width:30%;
    height: 40px;
    font-size: 18px;
    background:#007bff;
    color:white;
    border:none;
    cursor:pointer;
    
}
</style>
</head>

<body>

<div class="login-box">

<img src="assets/logo.png" width="150">

<h2>Card Sale System</h2>

<?php
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

<?php
if(isset($_GET['timeout'])){
    echo "
    <div style='
        background:#fff3cd;
        color:#856404;
        padding:10px;
        margin-bottom:15px;
        border-radius:5px;
        text-align:center;
    '>
        Session expired due to 10 minutes of inactivity.
    </div>";
}
?>
<form method="POST">

<input type="text"
name="username"
placeholder="Username"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button name="login">
Login
</button>

</form>

</div>

</body>
</html>