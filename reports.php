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

$exact_date = "";
$month = "";

$sql = "SELECT * FROM card_sales ORDER BY sale_date DESC";

if(isset($_GET['date_filter'])){

    $exact_date = $_GET['exact_date'];

    $sql = "SELECT * FROM card_sales
            WHERE sale_date = '$exact_date'
            ORDER BY sale_date DESC";
}

if(isset($_GET['month_filter'])){

    $month = $_GET['month'];

    $sql = "SELECT * FROM card_sales
            WHERE DATE_FORMAT(sale_date,'%Y-%m') = '$month'
            ORDER BY sale_date DESC";
}

$result = $conn->query($sql);

$total = 0;

$hnb_sub_total = 0;
$seylan_sub_total = 0;
$amex_sub_total = 0;
$seylan_amex_sub_total = 0;$total = 0;

$hnb_sub_total = 0;
$seylan_sub_total = 0;
$amex_sub_total = 0;
$seylan_amex_sub_total = 0;

?>

<!DOCTYPE html>
<html>
<head>

<title>Reports</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
    padding:20px;
}

.container{
    background:white;
    padding:20px;
    border-radius:10px;
}

h2{
    margin-top:0;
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

.top-bar{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:center;
    margin-bottom:20px;
}

input{
    padding:10px;
}

.btn{
    border:none;
    padding:10px 20px;
    color:white;
    cursor:pointer;
    border-radius:5px;
}

.filter-btn{
    background:#28a745;
}

.print-btn{
    background:#dc3545;
    text-decoration:none;
    display:inline-block;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
}

.total-box{
    margin-top:20px;
    background:#d4edda;
    padding:15px;
    font-size:20px;
    font-weight:bold;
}

</style>

</head>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<body>

<div class="container">

<h2>Card Sale Reports</h2>

<a href="index.php" class="home-btn">
← Back Home
</a>

<form method="GET">

<div class="top-bar">

<label>Exact Date</label>

<input type="date"
name="exact_date"
value="<?php echo $exact_date; ?>">

<button type="submit"
name="date_filter"
class="btn filter-btn">

Filter Date

</button>

<label>Month</label>

<input type="month"
name="month"
value="<?php echo $month; ?>">

<button type="submit"
name="month_filter"
class="btn filter-btn">

Filter Month

</button>

<?php

$print_link = "print.php";

if($exact_date != ""){
    $print_link .= "?exact_date=".$exact_date;
}

if($month != ""){
    $print_link .= "?month=".$month;
}

?>

<a href="<?php echo $print_link; ?>"
target="_blank"
class="btn print-btn">

Print Report

</a>

</div>

</form>

<label>To</label>

<input type="date"
name="to_date"
required
value="<?php echo $to_date; ?>">

<button type="submit"
name="filter"
class="btn filter-btn">

Filter Report

</button>

<a href="print.php?from=<?php echo $from_date; ?>&to=<?php echo $to_date; ?>"
target="_blank"
class="btn print-btn">

Print Report

</a>

</div>

</form>

<table>

<tr>

<th>ID</th>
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

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['sale_date']; ?></td>

<td><?php echo number_format($row['hnb_t1_net'],2); ?></td>

<td><?php echo number_format($row['amex_net'],2); ?></td>

<td><?php echo number_format($row['dcc_net'],2); ?></td>

<td><?php echo number_format($row['qr_net'],2); ?></td>

<td><?php echo number_format($row['seylan_net'],2); ?></td>

<td><?php echo number_format($row['seylan_amex_net'],2); ?></td>

<td>

<b>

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

</b>

</td>

</tr>

<?php } ?>

</table>



<div class="total-box">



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
<div style="width:450px;margin:30px auto;">

<canvas id="summaryChart"></canvas>

</div>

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

            tooltip:{
                callbacks:{
                    label:function(context){

                        let value = context.raw;

                        let percentage =
                            ((value / totalValue) * 100).toFixed(1);

                        return ' Rs.' +
                               value.toLocaleString() +
                               ' (' + percentage + '%)';
                    }
                }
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