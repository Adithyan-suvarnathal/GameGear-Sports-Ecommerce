<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['u_id'])) {
    $admin->redirect('login');
}

$u_id = $_SESSION['u_id'];
$cart_items = $admin->ret("SELECT c.*, p.p_name, p.p_price, p.p_image FROM cart c JOIN products p ON c.p_id = p.p_id WHERE u_id = '$u_id'")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | gamegare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>

/* =========================================
            CART PAGE PREMIUM CSS
========================================= */

body{
    background:
    radial-gradient(circle at top left, rgba(255,107,0,0.10), transparent 28%),
    radial-gradient(circle at bottom right, rgba(0,153,255,0.08), transparent 30%),
    linear-gradient(135deg,#f5f7ff,#eef2ff,#ffffff);

    overflow-x:hidden;
}

/* ===== FLOATING BACKGROUND ===== */

body::before{
    content:"";

    position:fixed;

    width:650px;
    height:650px;

    border-radius:50%;

    background:radial-gradient(circle, rgba(255,107,0,0.10), transparent 70%);

    top:-250px;
    left:-180px;

    z-index:-1;

    animation:floatGlow 10s ease-in-out infinite alternate;
}

body::after{
    content:"";

    position:fixed;

    width:500px;
    height:500px;

    border-radius:50%;

    background:radial-gradient(circle, rgba(0,153,255,0.08), transparent 70%);

    bottom:-220px;
    right:-180px;

    z-index:-1;

    animation:floatGlow2 12s ease-in-out infinite alternate;
}

@keyframes floatGlow{
    100%{
        transform:translateY(50px) scale(1.08);
    }
}

@keyframes floatGlow2{
    100%{
        transform:translateY(-40px) scale(1.1);
    }
}

/* =========================================
            PAGE TITLE
========================================= */

.tagline{
    display:inline-block;

    padding:10px 22px;

    border-radius:50px;

    background:rgba(255,107,0,0.08);

    color:#ff6b00;

    font-size:0.82rem;
    font-weight:800;

    letter-spacing:1px;

    text-transform:uppercase;
}

h1{
    letter-spacing:-2px;
}

/* =========================================
            CART PRODUCT CARD
========================================= */

.sm-card{
    position:relative;

    background:rgba(255,255,255,0.74);

    backdrop-filter:blur(20px);

    border-radius:35px;

    border:1px solid rgba(255,255,255,0.45);

    box-shadow:
    0 20px 45px rgba(0,0,0,0.06),
    inset 0 1px 0 rgba(255,255,255,0.6);

    transition:0.4s ease;

    overflow:hidden;
}

.sm-card::before{
    content:"";

    position:absolute;

    width:300px;
    height:300px;

    background:radial-gradient(circle, rgba(255,107,0,0.08), transparent 70%);

    top:-150px;
    right:-120px;
}

.sm-card:hover{
    transform:translateY(-8px);

    box-shadow:
    0 30px 60px rgba(0,0,0,0.10),
    0 0 35px rgba(255,107,0,0.10);
}

/* =========================================
            PRODUCT IMAGE
========================================= */

.sm-card img{
    border-radius:24px;

    background:#f8fafc;

    padding:12px;

    transition:0.35s ease;
}

.sm-card:hover img{
    transform:scale(1.06) rotate(-2deg);
}

/* =========================================
            REMOVE ICON
========================================= */

.sm-card a svg{
    transition:0.3s ease;
}

.sm-card a:hover svg{
    transform:rotate(90deg) scale(1.15);
}

/* =========================================
            ORDER SUMMARY
========================================= */

.glass-card{
    position:relative;

    overflow:hidden;

    background:rgba(255,255,255,0.76) !important;

    backdrop-filter:blur(24px);

    border-radius:40px;

    border:1px solid rgba(255,255,255,0.45);

    box-shadow:
    0 35px 70px rgba(0,0,0,0.08),
    inset 0 1px 0 rgba(255,255,255,0.6);
}

.glass-card::before{
    content:"";

    position:absolute;

    width:260px;
    height:260px;

    background:radial-gradient(circle, rgba(255,107,0,0.12), transparent 70%);

    top:-120px;
    right:-80px;
}

/* =========================================
            BUTTON
========================================= */

.btn-primary{
    position:relative;

    overflow:hidden;

    background:linear-gradient(135deg,#ff6b00,#ff9500) !important;

    border:none !important;

    color:white !important;

    border-radius:22px !important;

    font-weight:800 !important;

    letter-spacing:0.5px;

    box-shadow:
    0 18px 40px rgba(255,107,0,0.28);

    transition:0.35s ease;
}

.btn-primary::before{
    content:"";

    position:absolute;

    top:0;
    left:-120%;

    width:100%;
    height:100%;

    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.4),
        transparent
    );

    transition:0.6s ease;
}

.btn-primary:hover::before{
    left:120%;
}

.btn-primary:hover{
    transform:translateY(-5px) scale(1.03);

    box-shadow:
    0 25px 50px rgba(255,107,0,0.35);
}

/* =========================================
            EMPTY CART
========================================= */

.icon-circle{
    background:linear-gradient(135deg,#fff,#f5f5f5) !important;

    box-shadow:
    0 12px 25px rgba(0,0,0,0.05);

    border-radius:25px !important;
}

/* =========================================
            TOTAL PRICE
========================================= */

.total-price{
    font-size:2rem;

    font-weight:900;

    background:linear-gradient(to right,#ff6b00,#ff9500);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* =========================================
            CLEAR CART BUTTON
========================================= */

.clear-cart-btn{
    padding:12px 20px;

    border-radius:18px;

    background:rgba(244,63,94,0.08);

    transition:0.35s ease;
}

.clear-cart-btn:hover{
    background:#f43f5e;

    color:white !important;

    transform:translateY(-4px);
}

/* =========================================
            RESPONSIVE
========================================= */

@media(max-width:1000px){

    .container > div:nth-child(2){
        flex-direction:column;
    }

    .glass-card{
        margin-top:30px;
    }
}

@media(max-width:700px){

    .sm-card{
        flex-direction:column !important;

        text-align:center;
    }

    .sm-card img{
        width:150px !important;
        height:150px !important;

        margin:auto;
    }

    h1{
        font-size:2.4rem !important;
    }

    .glass-card{
        padding:30px !important;
    }
}

</style>
</head>
<body>
    <div class="main-wrapper" style="min-height: 100vh;">
        <?php include "component/navbar.php"; ?>
        <?php $admin->sessionMessage(); ?>

        <div class="container" style="margin-top: 60px; margin-bottom: 100px;">
            <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 50px;">
                <div>
                    <span class="tagline" style="margin-bottom: 0;">Basket</span>
                    <h1 style="font-size: 3rem; font-weight: 900;">Shopping <span style="color: var(--primary);">Cart</span></h1>
                </div>

                <?php if(!empty($cart_items)): ?>
                    <a href="controller/cartController.php?clear=1"
                       style="color: #f43f5e; font-weight: 700; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 8px;">
                        Clear Cart
                    </a>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 40px; align-items: flex-start;">

                <!-- CART ITEMS -->
                <div style="flex: 2;">
                    <?php 
                    $total = 0;
                    foreach($cart_items as $item): 
                        $subtotal = $item['p_price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>

                    <div class="sm-card"
                         style="margin-bottom: 20px; padding: 25px; gap: 30px; position: relative; align-items:center;">

                        <!-- ❌ REMOVE ICON -->
                        <a href="controller/cartController.php?remove=<?php echo $item['cart_id']; ?>"
                           style="position:absolute; top:12px; right:12px;
                                  width:32px; height:32px;
                                  display:flex; align-items:center; justify-content:center;
                                  border-radius:8px;
                                  text-decoration:none;
                                  font-size:18px;
                                  font-weight:900;
                                  color:#999;
                                  transition:0.2s;"
                           onmouseover="this.style.color='#f43f5e'; this.style.background='#fff0f3';"
                           onmouseout="this.style.color='#999'; this.style.background='transparent';">
                            ✕
                        </a>

                        <!-- PRODUCT IMAGE -->
                        <img src="../assets/images/<?php echo $item['p_image']; ?>"
                             style="width: 100px; height: 100px; object-fit: contain;"
                             alt="<?php echo $item['p_name']; ?>">

                        <!-- PRODUCT INFO -->
                        <div style="flex: 1;">
                            <h4 style="color: var(--text-muted); font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase;">
                                Product
                            </h4>
                            <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 5px;">
                                <?php echo $item['p_name']; ?>
                            </h3>
                            <p style="color: var(--primary); font-weight: 700;">
                                ₹<?php echo number_format($item['p_price'], 2); ?> each
                            </p>
                        </div>

                        <!-- QTY -->
                        <div style="text-align: center;">
                            <h4 style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 10px;">QTY</h4>

                            <div style="display:flex; align-items:center; justify-content:center; gap:10px;">

                                <a href="controller/cartController.php?action=decrease&id=<?php echo $item['cart_id']; ?>"
                                   style="width:30px;height:30px;border-radius:8px;background:#eee;display:flex;align-items:center;justify-content:center;text-decoration:none;font-weight:900;">
                                    −
                                </a>

                                <div style="font-weight: 900; font-size: 1.2rem;">
                                    <?php echo $item['quantity']; ?>
                                </div>

                                <a href="controller/cartController.php?action=increase&id=<?php echo $item['cart_id']; ?>"
                                   style="width:30px;height:30px;border-radius:8px;background:#ff6b00;color:white;display:flex;align-items:center;justify-content:center;text-decoration:none;font-weight:900;">
                                    +
                                </a>

                            </div>
                        </div>

                        <!-- SUBTOTAL -->
                        <div style="text-align: right; min-width: 120px;">
                            <h4 style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 5px;">Subtotal</h4>
                            <h3 style="font-size: 1.5rem; font-weight: 900;">
                                ₹<?php echo number_format($subtotal, 2); ?>
                            </h3>
                        </div>

                    </div>

                    <?php endforeach; ?>

                    <?php if(empty($cart_items)): ?>
                        <div class="sm-card" style="padding: 100px; text-align:center;">
                            <h2>Your cart is empty</h2>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- SUMMARY -->
                <?php if(!empty($cart_items)): ?>
                <div style="flex: 1;">
                    <div class="glass-card" style="background: white; border-radius: 40px; padding: 40px;">
                        <h2>Order Summary</h2>

                        <div style="display:flex; justify-content:space-between;">
                            <span>Subtotal</span>
                            <span>₹<?php echo number_format($total, 2); ?></span>
                        </div>

                       <div style="margin-top:30px;">
                         <a href="payment.php" class="btn btn-primary"
                            style="width:100%; text-align:center; display:block;">
                            PROCEED TO CHECKOUT
                         </a>
                       </div>

                        <div style="margin-top:15px;">
                            <a href="orders.php"
       style="
       display:flex;
       align-items:center;
       justify-content:center;
       gap:10px;
       padding:16px;
       border-radius:18px;
       text-decoration:none;
       background:rgba(0,153,255,0.08);
       color:#0099ff;
       font-weight:800;
       transition:.3s;"
       onmouseover="this.style.background='#0099ff';this.style.color='white';this.style.transform='translateY(-3px)'"
       onmouseout="this.style.background='rgba(0,153,255,0.08)';this.style.color='#0099ff';this.style.transform='translateY(0)'">

        📦 VIEW ORDER DETAILS
    </a>
</div>

                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>

        <?php include "component/footer.php"; ?>
    </div>
</body>
</html>