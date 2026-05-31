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

$rates = [];

$get_rates = $conn->query("SELECT * FROM rates");

while($r = $get_rates->fetch_assoc()){

    $rates[$r['bank_name']] = $r['rate'];

}

if(isset($_POST['save'])){

    $sale_date = $_POST['sale_date'];

    $hnb_t1_amount = $_POST['hnb_t1_amount'];
    $hnb_t1_rate = $_POST['hnb_t1_rate'];
    $hnb_t1_charge = $_POST['hnb_t1_charge'];
    $hnb_t1_net = $_POST['hnb_t1_net'];

    $amex_amount = $_POST['amex_amount'];
    $amex_rate = $_POST['amex_rate'];
    $amex_charge = $_POST['amex_charge'];
    $amex_net = $_POST['amex_net'];

    $dcc_amount = $_POST['dcc_amount'];
    $dcc_rate = $_POST['dcc_rate'];
    $dcc_charge = $_POST['dcc_charge'];
    $dcc_net = $_POST['dcc_net'];

    $qr_amount = $_POST['qr_amount'];
    $qr_rate = $_POST['qr_rate'];
    $qr_charge = $_POST['qr_charge'];
    $qr_net = $_POST['qr_net'];

    $seylan_amount = $_POST['seylan_amount'];
    $seylan_rate = $_POST['seylan_rate'];
    $seylan_charge = $_POST['seylan_charge'];
    $seylan_net = $_POST['seylan_net'];

    $seylan_amex_amount = $_POST['seylan_amex_amount'];
    $seylan_amex_rate = $_POST['seylan_amex_rate'];
    $seylan_amex_charge = $_POST['seylan_amex_charge'];
    $seylan_amex_net = $_POST['seylan_amex_net'];

    $grand_total = $_POST['grand_total'];

    $sql = "INSERT INTO card_sales(

        sale_date,

        hnb_t1_amount,
        hnb_t1_rate,
        hnb_t1_charge,
        hnb_t1_net,

        amex_amount,
        amex_rate,
        amex_charge,
        amex_net,

        dcc_amount,
        dcc_rate,
        dcc_charge,
        dcc_net,

        qr_amount,
        qr_rate,
        qr_charge,
        qr_net,

        seylan_amount,
        seylan_rate,
        seylan_charge,
        seylan_net,

        seylan_amex_amount,
        seylan_amex_rate,
        seylan_amex_charge,
        seylan_amex_net,

        grand_total

    ) VALUES(

        '$sale_date',

        '$hnb_t1_amount',
        '$hnb_t1_rate',
        '$hnb_t1_charge',
        '$hnb_t1_net',

        '$amex_amount',
        '$amex_rate',
        '$amex_charge',
        '$amex_net',

        '$dcc_amount',
        '$dcc_rate',
        '$dcc_charge',
        '$dcc_net',

        '$qr_amount',
        '$qr_rate',
        '$qr_charge',
        '$qr_net',

        '$seylan_amount',
        '$seylan_rate',
        '$seylan_charge',
        '$seylan_net',

        '$seylan_amex_amount',
        '$seylan_amex_rate',
        '$seylan_amex_charge',
        '$seylan_amex_net',

        '$grand_total'
    )";

    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Entry</title>

<style>
    
    .home-btn{
    display:inline-block;
    margin-bottom:20px;
    background:#007bff;
    color:white;
    text-decoration:none;
    padding:10px 15px;
    border-radius:5px;
}

.home-btn:hover{
    background:#007bff;
}

   .home-btn{
    display:inline-block;
    margin-bottom:20px;
    background:#007bff;
    color:white;
    text-decoration:none;
    padding:10px 15px;
    border-radius:5px;
}

.home-btn:hover{
    background:#007bff;
}
body{
    font-family:Arial;
    background:#f4f4f4;
    padding:20px;
}

.container{
    background:white;
    padding:30px;
    max-width:1000px;
    margin:auto;
    border-radius:10px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    border:1px solid #ccc;
    padding:10px;
}

th{
    background:#007bff;
    color:white;
}

input{
    width:100%;
    padding:8px;
}

.btn{
    background:#007bff;
    color:white;
    border:none;
    padding:15px;
    width:100%;
}

.total{
    background:#d4edda;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>Card Sale Data Entry</h2>

<a href="index.php" class="home-btn">
    ← Back Home
</a>

<a href="reports.php" class="home-btn">
    ← Report
</a>

<form method="POST">

<table>

<tr>
<td>Date</td>
<td colspan="4">
<input type="date" name="sale_date" required>
</td>
</tr>

<table border="1">

<tr style="background:#007bff;color:white;">

<th style="width:40%;">
Card Type
</th>

<th>
Gross Amount
</th>

<th>
Net Amount
</th>

</tr>

<tr>

<td>
HNB T1 Card
</td>

<td>

<input type="number"
id="hnb_t1"
name="hnb_t1_amount"
value="0"
step="0.01">

<input type="hidden"
id="hnb_t1_rate"
name="hnb_t1_rate"
value="<?php echo (float)$rates['hnb_t1']; ?>">

<input type="hidden"
id="hnb_t1_charge"
name="hnb_t1_charge">

</td>

<td>

<input type="number"
id="hnb_t1_net"
name="hnb_t1_net"
readonly>

</td>

</tr>

<tr>

<td>
HNB AMEX
</td>

<td>

<input type="number"
id="amex"
name="amex_amount"
value="0"
step="0.01">

<input type="hidden"
id="amex_rate"
name="amex_rate"
value="<?php echo (float)$rates['amex']; ?>">

<input type="hidden"
id="amex_charge"
name="amex_charge">

</td>

<td>

<input type="number"
id="amex_net"
name="amex_net"
readonly>

</td>

</tr>

<tr>

<td>
DCC FC
</td>

<td>

<input type="number"
id="dcc"
name="dcc_amount"
value="0"
step="0.01">

<input type="hidden"
id="dcc_rate"
name="dcc_rate"
value="<?php echo (float)$rates['dcc']; ?>">

<input type="hidden"
id="dcc_charge"
name="dcc_charge">

</td>

<td>

<input type="number"
id="dcc_net"
name="dcc_net"
readonly>

</td>

</tr>

<tr>

<td>
QR Total
</td>

<td>

<input type="number"
id="qr"
name="qr_amount"
value="0"
step="0.01">

<input type="hidden"
id="qr_rate"
name="qr_rate"
value="<?php echo (float)$rates['qr']; ?>">

<input type="hidden"
id="qr_charge"
name="qr_charge">

</td>

<td>

<input type="number"
id="qr_net"
name="qr_net"
readonly>

</td>

</tr>

<tr>

<td>
Seylan
</td>

<td>

<input type="number"
id="seylan"
name="seylan_amount"
value="0"
step="0.01">

<input type="hidden"
id="seylan_rate"
name="seylan_rate"
value="<?php echo (float)$rates['seylan']; ?>">

<input type="hidden"
id="seylan_charge"
name="seylan_charge">

</td>

<td>

<input type="number"
id="seylan_net"
name="seylan_net"
readonly>

</td>

</tr>

<tr>

<td>
Seylan AMEX
</td>

<td>

<input type="number"
id="seylan_amex"
name="seylan_amex_amount"
value="0"
step="0.01">

<input type="hidden"
id="seylan_amex_rate"
name="seylan_amex_rate"
value="<?php echo (float)$rates['seylan_amex']; ?>">

<input type="hidden"
id="seylan_amex_charge"
name="seylan_amex_charge">

</td>

<td>

<input type="number"
id="seylan_amex_net"
name="seylan_amex_net"
readonly>

</td>

</tr>

<tr style="background:#d4edda;">

<td colspan="2">

<b style="font-size:22px;">
Grand Net Total
</b>

</td>

<td>

<input type="number"
id="grand_total"
name="grand_total"
readonly
style="
font-size:24px;
font-weight:bold;
background:#fff3cd;
">

</td>

</tr>

<tr>

<td colspan="3">

<button type="submit"
class="btn"
name="save">

Save Data

</button>

</td>

</tr>

</table>

</table>

</form>

</div>

<script>

function calculateRow(amountId, rateId, chargeId, netId){

    let amount =
        parseFloat(document.getElementById(amountId).value);

    if(isNaN(amount)){
        amount = 0;
    }

    let rate =
        parseFloat(document.getElementById(rateId).value);

    if(isNaN(rate)){
        rate = 0;
    }

    let charge =
    amount * rate / 100;

    let net =
        amount - charge;

    document.getElementById(chargeId).value =
        charge.toFixed(2);

    document.getElementById(netId).value =
        net.toFixed(2);

    return net;
}

function calculateAll(){

    let total = 0;

    total += calculateRow(
        'hnb_t1',
        'hnb_t1_rate',
        'hnb_t1_charge',
        'hnb_t1_net'
    );

    total += calculateRow(
        'amex',
        'amex_rate',
        'amex_charge',
        'amex_net'
    );

    total += calculateRow(
        'dcc',
        'dcc_rate',
        'dcc_charge',
        'dcc_net'
    );

    total += calculateRow(
        'qr',
        'qr_rate',
        'qr_charge',
        'qr_net'
    );

    total += calculateRow(
        'seylan',
        'seylan_rate',
        'seylan_charge',
        'seylan_net'
    );

    total += calculateRow(
        'seylan_amex',
        'seylan_amex_rate',
        'seylan_amex_charge',
        'seylan_amex_net'
    );

    document.getElementById('grand_total').value =
        total.toFixed(2);
}

document.addEventListener('DOMContentLoaded', function(){

    calculateAll();

    let inputs = document.querySelectorAll('input');

    inputs.forEach(function(input){

        input.addEventListener('input', function(){

            calculateAll();

        });

    });

});

</script>

</body>
</html>