<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['u_id'])) {
    $admin->redirect('login');
}

$u_id = $_SESSION['u_id'];

$cart_items = $admin->ret("
    SELECT c.*, p.p_price 
    FROM cart c 
    JOIN products p ON c.p_id = p.p_id 
    WHERE u_id = '$u_id'
")->fetchAll(PDO::FETCH_ASSOC);

if(empty($cart_items)) {
    $admin->redirect('cart');
}

$total = 0;
foreach($cart_items as $item) {
    $total += ($item['p_price'] * $item['quantity']);
}

$u_details = $admin->ret("SELECT * FROM users WHERE u_id = '$u_id'")->fetchAll(PDO::FETCH_ASSOC)[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout | GAMEGEAR</title>

<link rel="stylesheet" href="../css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">

<style>
body{
    background: radial-gradient(circle at top left, rgba(255,107,0,0.12), transparent 30%),
                radial-gradient(circle at bottom right, rgba(0,153,255,0.10), transparent 30%),
                linear-gradient(135deg,#f7f8ff,#ffffff);
}

/* LEFT + RIGHT LAYOUT */
.checkout-wrapper{
    display:flex;
    gap:40px;
}

/* GLASS CARD */
.glass-card{
    background:white;
    border-radius:30px;
    padding:30px;
    box-shadow:0 30px 60px rgba(0,0,0,0.06);
    border:1px solid #eee;
}

/* PAYMENT OPTIONS */
.payment-option{
    cursor:pointer;
}

.payment-option input{
    display:none;
}

.pay-box{
    padding:25px;
    border-radius:18px;
    border:2px solid #eee;
    background:#fff;
    text-align:center;
    transition:0.3s;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:10px;
}

.payment-option input:checked + .pay-box{
    border-color: var(--primary);
    background: #fff5ee;
    transform: translateY(-3px);
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* SECTIONS */
.payment-section{
    margin-top:20px;
    padding:25px;
    border-radius:20px;
    background:#f9f9f9;
    border:1px solid #eee;
}

.payment-section input{
    width:100%;
    padding:12px;
    margin-bottom:10px;
    border-radius:12px;
    border:1px solid #ddd;
    outline:none;
}

.payment-section input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(255,107,0,0.1);
}

/* BUTTON */
.place-btn{
    width:100%;
    padding:22px;
    border:none;
    border-radius:18px;
    background:linear-gradient(135deg,#ff6b00,#ff3d00);
    color:white;
    font-weight:900;
    font-size:1rem;
    cursor:pointer;
    transition:0.3s;
}

.place-btn:hover{
    transform:scale(1.03);
}
<style>
.payment-option { cursor: pointer; }

.payment-option input {
    display: none;
}

/* ===== Payment Box (clean premium UI) ===== */
.pay-box {
    padding: 22px;
    border-radius: 18px;
    border: 2px solid #eaeaea;
    background: #ffffff;
    text-align: center;
    font-weight: 700;
    font-size: 0.95rem;
    transition: all 0.25s ease;
    box-shadow: 0 6px 18px rgba(0,0,0,0.04);
}

/* hover effect only */
.pay-box:hover {
    transform: translateY(-3px);
    border-color: #ff6b00;
    box-shadow: 0 10px 25px rgba(255,107,0,0.12);
}

/* selected state */
.payment-option input:checked + .pay-box {
    border-color: #ff6b00;
    background: linear-gradient(135deg, #fff5ee, #ffffff);
    color: #ff6b00;
    box-shadow: 0 12px 30px rgba(255,107,0,0.15);
}

/* ===== Inputs ===== */
input, textarea {
    width: 100%;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid #e6e6e6;
    outline: none;
    transition: 0.2s ease;
    font-size: 0.95rem;
    background: #fafafa;
}

input:focus, textarea:focus {
    border-color: #ff6b00;
    box-shadow: 0 0 0 3px rgba(255,107,0,0.12);
    background: #fff;
}

/* ===== Card Sections ===== */
#card-section, #upi-section {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== Order Summary Styling ===== */
.order-review-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 0.95rem;
    color: #333;
}

.order-review-item span:first-child {
    color: #777;
}

/* ===== Total ===== */
.total-amount {
    font-size: 1.6rem;
    font-weight: 900;
    color: #ff6b00;
}

/* ===== Button ===== */
.btn.btn-primary {
    width: 100%;
    justify-content: center;
    padding: 18px;
    border-radius: 14px;
    font-weight: 800;
    letter-spacing: 1px;
    transition: 0.25s ease;
    background: linear-gradient(135deg, #ff6b00, #ff3d00);
    border: none;
    color: #fff;
}

.btn.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(255,107,0,0.25);
}

/* ===== Container polish only (no layout change) ===== */
.glass-card {
    transition: 0.2s ease;
}

.glass-card:hover {
    transform: translateY(-2px);
}
</style>
</style>

</head>

<body>

<div class="main-wrapper">

<?php include "component/navbar.php"; ?>

<div class="container" style="margin-top:60px;margin-bottom:100px;">

<h1 style="font-size:3rem;font-weight:900;margin-bottom:40px;">
Finalize <span style="color:var(--primary)">Order</span>
</h1>

<form action="controller/orderController.php" method="POST">

<div class="checkout-wrapper">

<!-- LEFT -->
<div style="flex:2;">

<div class="glass-card">

<h2>Shipping Details</h2>

<textarea name="address" style="width:100%;height:120px;padding:15px;border-radius:15px;border:1px solid #ddd;">
<?php echo $u_details['u_address']; ?>
</textarea>

</div>

<br>

<div class="glass-card">

<h2>Payment Method</h2>

<label class="payment-option">
<input type="radio" name="pay_method" value="COD" checked>
<div class="pay-box">COD</div>
</label>

<label class="payment-option">
<input type="radio" name="pay_method" value="Online">
<div class="pay-box">CARD</div>
</label>

<label class="payment-option">
<input type="radio" name="pay_method" value="UPI">
<div class="pay-box">UPI</div>
</label>

<!-- CARD -->
<div id="card-section" class="payment-section" style="display:none;">
<input type="text" name="card_no" placeholder="Card Number (optional)">
<input type="text" name="card_exp" placeholder="Expiry (optional)">
</div>

<!-- UPI -->
<div id="upi-section" class="payment-section" style="display:none;">
<input type="text" name="ref_no" placeholder="UPI Reference (optional)">
</div>

</div>

</div>

<!-- RIGHT -->
<div style="flex:1;">

<div class="glass-card" style="position:sticky;top:40px;">

<h2>Order Summary</h2>

<?php foreach($cart_items as $item): ?>
<p>
<?= $item['p_id'] ?> x <?= $item['quantity'] ?>
</p>
<?php endforeach; ?>

<hr>

<h3>Total: ₹<?= number_format($total,2) ?></h3>

<input type="hidden" name="total" value="<?= $total ?>">

<button type="submit" name="place_order" class="place-btn">
PLACE ORDER
</button>

</div>

</div>

</div>

</form>

</div>

<?php include "component/footer.php"; ?>

</div>

<script>
const radios = document.querySelectorAll('input[name="pay_method"]');
const card = document.getElementById('card-section');
const upi = document.getElementById('upi-section');

radios.forEach(r=>{
    r.addEventListener('change', ()=>{
        card.style.display = 'none';
        upi.style.display = 'none';

        if(r.value === 'Online') card.style.display = 'block';
        if(r.value === 'UPI') upi.style.display = 'block';
    });
});
</script>

</body>
</html>