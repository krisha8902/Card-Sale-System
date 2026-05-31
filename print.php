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

$total = 0;

$hnb_sub_total = 0;
$seylan_sub_total = 0;
$amex_sub_total = 0;
$seylan_amex_sub_total = 0;

$title = "Card Sale Report";

$sql = "SELECT * FROM card_sales ORDER BY sale_date ASC";

if(isset($_GET['exact_date']) && $_GET['exact_date'] != ""){

    $exact_date = $_GET['exact_date'];

    $title = "Daily Report : ".$exact_date;

    $sql = "SELECT * FROM card_sales
            WHERE sale_date = '$exact_date'
            ORDER BY sale_date ASC";
}

if(isset($_GET['month']) && $_GET['month'] != ""){

    $month = $_GET['month'];

    $title = "Monthly Report : ".$month;

    $sql = "SELECT * FROM card_sales
            WHERE DATE_FORMAT(sale_date,'%Y-%m') = '$month'
            ORDER BY sale_date ASC";
}

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>Print Report</title>
<div style="text-align:center;margin-bottom:20px;">

    <img src="assets/logo.png"
         alt="Link Ayurveda"
         style="height:90px;">

    <h2 style="margin:5px 0;">
        Link Ayurveda Osu
    </h2>

    <h3 style="margin:0;">
        Card Sale Report
    </h3>

    <p>
        Generated On:
        <?php echo date('d-m-Y H:i'); ?>
    </p>

</div>

<style>

    .home-btn{
    display:inline-block;
    padding:10px 15px;
    background:#6c757d;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin-bottom:20px;
}

.home-btn:hover{
    background:#545b62;
}

body{
    font-family:Arial;
    padding:20px;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    border:1px solid black;
    padding:8px;
    text-align:center;
}

th{
    background:#eee;
}

.print-btn{
    padding:10px 20px;
    border:none;
    background:#007bff;
    color:white;
    cursor:pointer;
    margin-bottom:20px;
}

.total{
    margin-top:20px;
    font-size:20px;
    font-weight:bold;
}

@media print{

    .print-btn,
.home-btn{
    display:none;
}
.report-header{
    text-align:center;
    margin-bottom:20px;
}

.report-header img{
    height:90px;
}

.report-header h2{
    margin:5px 0;
}

.report-header h3{
    margin:0;
}

}

</style>

</head>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<hr>

<div style="text-align:center;font-size:12px;margin-top:20px;">

    Link Ayurveda Osu<br>
    Card Sale Management System

</div>

<body>

<button onclick="window.print()" class="print-btn">
Print Now
</button>

<a href="index.php" class="home-btn">
← Home
</a>

<h2><?php echo $title; ?></h2>


<table>

<tr>

<th>Date</th>

<th>HNB T1</th>
<th>AMEX</th>
<th>DCC</th>
<th>QR</th>
<th>Seylan</th>
<th>Seylan AMEX</th>

<th>Grand Total</th>

</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['sale_date']; ?></td>

<td><?php echo number_format($row['hnb_t1_net'],2); ?></td>

<td><?php echo number_format($row['amex_net'],2); ?></td>

<td><?php echo number_format($row['dcc_net'],2); ?></td>

<td><?php echo number_format($row['qr_net'],2); ?></td>

<td><?php echo number_format($row['seylan_net'],2); ?></td>

<td><?php echo number_format($row['seylan_amex_net'],2); ?></td>

<td>

<?php

echo number_format($row['grand_total'],2);

$hnb_total =
$row['hnb_t1_net'] +
$row['dcc_net'] +
$row['qr_net'];

$seylan_total =
$row['seylan_net'];

$amex_total =
$row['amex_net'];

$seylan_amex_total =
$row['seylan_amex_net'];

$hnb_sub_total += $hnb_total;

$seylan_sub_total += $seylan_total;

$amex_sub_total += $amex_total;

$seylan_amex_sub_total += $seylan_amex_total;

$total += $row['grand_total'];

?>

</td>

</tr>

<?php } ?>

</table>

<div class="total">

HNB Sub Total :
Rs. <?php echo number_format($hnb_sub_total,2); ?>

<br><br>

Seylan Sub Total :
Rs. <?php echo number_format($seylan_sub_total,2); ?>

<br><br>

AMEX Sub Total :
Rs. <?php echo number_format($amex_sub_total,2); ?>

<br><br>

Seylan AMEX Sub Total :
Rs. <?php echo number_format($seylan_amex_sub_total,2); ?>

<br><br>

Grand Total :
Rs. <?php echo number_format($total,2); ?>

</div>

<div style="width:450px;margin:40px auto;">

<canvas id="summaryChart"></canvas>

</div>

<script>

const totalValue =
    <?php echo $hnb_sub_total + $seylan_sub_total + $amex_sub_total + $seylan_amex_sub_total; ?>;

const hnbPercent =
    ((<?php echo $hnb_sub_total; ?> / totalValue) * 100).toFixed(1);

const seylanPercent =
    ((<?php echo $seylan_sub_total; ?> / totalValue) * 100).toFixed(1);

const amexPercent =
    ((<?php echo $amex_sub_total; ?> / totalValue) * 100).toFixed(1);

const seylanAmexPercent =
    ((<?php echo $seylan_amex_sub_total; ?> / totalValue) * 100).toFixed(1);

const ctx = document.getElementById('summaryChart');

new Chart(ctx, {

    type: 'pie',

    data: {

        labels: [

            'HNB (' + hnbPercent + '%)',
            'Seylan (' + seylanPercent + '%)',
            'AMEX (' + amexPercent + '%)',
            'Seylan AMEX (' + seylanAmexPercent + '%)'

        ],

        datasets: [{

            data: [

                <?php echo $hnb_sub_total; ?>,
                <?php echo $seylan_sub_total; ?>,
                <?php echo $amex_sub_total; ?>,
                <?php echo $seylan_amex_sub_total; ?>

            ],

            backgroundColor: [

                '#007bff',
                '#28a745',
                '#ffc107',
                '#dc3545'

            ]

        }]

    },

    options: {

        responsive:true,

        plugins:{

            legend:{
                position:'bottom'
            },

            title:{
                display:true,
                text:'Card Sale Summary Chart'
            }

        }

    }

});

</script>

</body>
</html>