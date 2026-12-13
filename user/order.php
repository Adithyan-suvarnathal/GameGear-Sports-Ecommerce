<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    $admin->redirect('login');
}

$u_id=$_SESSION['u_id'];

$orders=$admin->ret("
SELECT * FROM orders
WHERE u_id='$u_id'
ORDER BY o_date DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders | GAMEGEAR</title>

<link rel="stylesheet" href="../css/style.css">

<style>

body{
background:
linear-gradient(135deg,#f8faff,#ffffff);
}

.order-card{

background:white;

padding:30px;

border-radius:25px;

margin-bottom:25px;

box-shadow:
0 15px 40px rgba(0,0,0,.06);

border:1px solid #eee;

transition:.3s;
}

.order-card:hover{

transform:translateY(-5px);

}

.status{

padding:8px 14px;

border-radius:50px;

font-size:.8rem;

font-weight:800;

display:inline-block;
}

.Pending{
background:#fff4e5;
color:#ff9800;
}

.Processing{
background:#e8f1ff;
color:#0066ff;
}

.Shipped{
background:#f3ebff;
color:#8a2be2;
}

.Delivered{
background:#e8fff0;
color:#0e9f4b;
}

.Cancelled{
background:#ffe5e5;
color:red;
}

</style>

</head>

<body>

<?php include "component/navbar.php"; ?>

<div class="container"
style="margin-top:70px;
margin-bottom:100px;">

<h1 style="
font-size:3rem;
font-weight:900;
margin-bottom:40px;">

My <span style="color:var(--primary)">Orders</span>

</h1>

<?php if(empty($orders)): ?>

<div class="order-card"
style="text-align:center;">

<h2>No orders found</h2>

<p>You haven't placed any order yet.</p>

<a href="shop"
class="btn btn-primary">

Start Shopping

</a>

</div>

<?php endif; ?>


<?php foreach($orders as $row): ?>

<div class="order-card">

<div style="
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;">

<div>

<h2>
Order #<?= $row['o_id'] ?>
</h2>

<p style="color:#888;">
<?= date('d M Y h:i A',
strtotime($row['o_date'])) ?>
</p>

</div>

<div class="status <?= $row['o_status'] ?>">

<?= $row['o_status'] ?>

</div>

</div>

<hr>

<div style="
display:flex;
justify-content:space-between;
margin-top:20px;">

<div>

<p style="color:#999">
Total Amount
</p>

<h2>
₹<?= number_format($row['total_amount'],2) ?>
</h2>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

<?php include "component/footer.php"; ?>

</body>
</html>