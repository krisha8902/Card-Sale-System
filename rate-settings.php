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
<?php

include 'db.php';

if(isset($_POST['save'])){

    foreach($_POST['rate'] as $id => $value){

        $id = intval($id);

        $value = floatval($value);

        $sql = "UPDATE rates
                SET rate='$value'
                WHERE id='$id'";

        $conn->query($sql);

    }

    echo "<script>alert('Rates Updated Successfully');</script>";
}

$result = $conn->query("SELECT * FROM rates");

?>

<!DOCTYPE html>
<html>
<head>

<title>Rate Settings</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
    padding:20px;
}

.container{
    background:white;
    max-width:700px;
    margin:auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    margin-top:0;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    border:1px solid #ccc;
    padding:12px;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
}

input{
    width:100%;
    padding:10px;
    box-sizing:border-box;
}

.btn{
    background:#28a745;
    color:white;
    border:none;
    padding:15px;
    width:100%;
    margin-top:20px;
    cursor:pointer;
    font-size:16px;
}

.btn:hover{
    background:#218838;
}

.home-btn{
    display:inline-block;
    margin-bottom:20px;
    background:#6c757d;
    color:white;
    text-decoration:none;
    padding:10px 15px;
    border-radius:5px;
}

.home-btn:hover{
    background:#545b62;
}

</style>

</head>

<body>

<div class="container">

<h2>Rate Settings</h2>

<a href="index.php" class="home-btn">
← Back Home
</a>

<form method="POST">

<table>

<tr>
<th>ID</th>
<th>Bank Name</th>
<th>Rate %</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo strtoupper($row['bank_name']); ?>
</td>

<td>

<input type="number"
step="0.01"
name="rate[<?php echo $row['id']; ?>]"
value="<?php echo $row['rate']; ?>">

</td>

</tr>

<?php } ?>

</table>

<button type="submit"
name="save"
class="btn">

Save Rates

</button>

</form>

</div>

</body>
</html>