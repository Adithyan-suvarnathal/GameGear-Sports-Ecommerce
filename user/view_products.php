<?php
include "../config.php";
$admin = new Admin();

$c_id = $_GET['c_id'] ?? null;
$search = $_GET['search'] ?? null;

if ($search) {
    $safe_search = addslashes($search);
    if ($c_id) {
        $products = $admin->ret("SELECT * FROM products WHERE c_id = '$c_id' AND p_name LIKE '%$safe_search%'")->fetchAll(PDO::FETCH_ASSOC);
        $cat_title = $admin->ret("SELECT c_name FROM categories WHERE c_id = '$c_id'")->fetchAll(PDO::FETCH_ASSOC)[0]['c_name'] ?? 'Products';
        $title = $cat_title . " (Search: " . htmlspecialchars($search) . ")";
    } else {
        $products = $admin->ret("SELECT * FROM products WHERE p_name LIKE '%$safe_search%'")->fetchAll(PDO::FETCH_ASSOC);
        $title = "Search: " . htmlspecialchars($search);
    }
} else if ($c_id) {
    $products = $admin->ret("SELECT * FROM products WHERE c_id = '$c_id'")->fetchAll(PDO::FETCH_ASSOC);
    $title = $admin->ret("SELECT c_name FROM categories WHERE c_id = '$c_id'")->fetchAll(PDO::FETCH_ASSOC)[0]['c_name'] ?? 'Products';
} else {
    $products = $admin->ret("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
    $title = 'All Products';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $title; ?> | gamegare</title>
<link rel="stylesheet" href="../css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">

<style>

/* (YOUR CSS UNCHANGED — ONLY ONE FIX ADDED BELOW) */

/* ===== BODY ===== */
/* (YOUR CSS UNCHANGED — ONLY ONE FIX ADDED BELOW) */

/* ===== BODY ===== */
body{
    background:
    radial-gradient(circle at top left, rgba(255,107,0,0.12), transparent 26%),
    radial-gradient(circle at bottom right, rgba(0,153,255,0.10), transparent 28%),
    linear-gradient(135deg, #f5f7ff 0%, #eef2ff 45%, #ffffff 100%);
    overflow-x: hidden;
}

/* ===================================
   GAMEGEAR ULTRA PREMIUM STORE CSS
=================================== */

/* ===== BODY ===== */

body{
    background:
    radial-gradient(circle at top left, rgba(255,107,0,0.12), transparent 26%),
    radial-gradient(circle at bottom right, rgba(0,153,255,0.10), transparent 28%),
    linear-gradient(135deg, #f5f7ff 0%, #eef2ff 45%, #ffffff 100%);
    
    overflow-x: hidden;
}

/* ===== FLOATING GLOW ===== */

.main-wrapper::before{
    content: "";

    position: fixed;

    width: 550px;
    height: 550px;

    background: radial-gradient(circle, rgba(255,107,0,0.10), transparent 70%);

    top: -250px;
    left: -180px;

    z-index: -1;
}

.main-wrapper::after{
    content: "";

    position: fixed;

    width: 450px;
    height: 450px;

    background: radial-gradient(circle, rgba(0,153,255,0.08), transparent 70%);

    bottom: -250px;
    right: -150px;

    z-index: -1;
}

/* ===== HEADER ===== */

.container h1{
    font-size: 4rem !important;
    font-weight: 900;
    letter-spacing: -2px;
    color: #111;
    line-height: 1;
}

/* ===== TAGLINE ===== */

.tagline{
    padding: 12px 22px;

    border-radius: 60px;

    background: rgba(255,255,255,0.72);

    backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.45);

    color: #ff6b00;

    font-weight: 800;

    letter-spacing: 1px;

    text-transform: uppercase;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.06),
    inset 0 1px 0 rgba(255,255,255,0.5);
}

/* ===== SEARCH BOX ===== */

form{
    position: relative;
}

form input{
    width: 100% !important;

    padding: 18px 60px 18px 28px !important;

    border-radius: 60px !important;

    border: 1px solid rgba(255,255,255,0.4) !important;

    background: rgba(255,255,255,0.72) !important;

    backdrop-filter: blur(20px);

    font-size: 0.96rem;

    font-weight: 600;

    color: #111;

    transition: 0.35s ease;

    box-shadow:
    0 12px 30px rgba(0,0,0,0.05),
    inset 0 1px 0 rgba(255,255,255,0.45);
}

form input:focus{
    outline: none;

    transform: scale(1.02);

    border-color: rgba(255,107,0,0.35) !important;

    box-shadow:
    0 18px 40px rgba(255,107,0,0.12);
}

/* ===== SEARCH BUTTON ===== */

form button.icon-circle{
    width: 46px !important;
    height: 46px !important;

    border-radius: 50% !important;

    background: linear-gradient(135deg, #ff6b00, #ff9500) !important;

    color: white !important;

    top: 3px !important;
    right: 4px !important;

    box-shadow:
    0 12px 25px rgba(255,107,0,0.28);

    transition: 0.35s ease;
}

form button.icon-circle:hover{
    transform: scale(1.08) rotate(8deg);
}

/* ===== PRODUCT GRID ===== */

.product-grid{
    display: grid;

    grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));

    gap: 35px;

    margin-top: 20px;
}

/* ===== PRODUCT CARD ===== */

.sm-card{
    position: relative !important;

    overflow: hidden;

    border-radius: 35px;

    background: rgba(255,255,255,0.72);

    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);

    border: 1px solid rgba(255,255,255,0.45);

    box-shadow:
    0 20px 45px rgba(0,0,0,0.08),
    inset 0 1px 0 rgba(255,255,255,0.5);

    transition: 0.45s ease;
}

/* ===== GLOW ===== */

.sm-card::before{
    content: "";

    position: absolute;

    width: 300px;
    height: 300px;

    background: radial-gradient(circle, rgba(255,107,0,0.16), transparent 70%);

    top: -150px;
    right: -120px;

    transition: 0.5s ease;
}

.sm-card::after{
    content: "";

    position: absolute;

    width: 240px;
    height: 240px;

    background: radial-gradient(circle, rgba(0,153,255,0.08), transparent 70%);

    bottom: -140px;
    left: -100px;
}

/* ===== HOVER ===== */

.sm-card:hover{
    transform: translateY(-15px) scale(1.02);

    box-shadow:
    0 35px 70px rgba(0,0,0,0.15),
    0 0 45px rgba(255,107,0,0.15);
}

.sm-card:hover::before{
    transform: scale(1.2);
}

/* ===== PRODUCT LINK ===== */

.sm-card a{
    position: relative;
    z-index: 2;
}

/* ===== IMAGE ===== */

.sm-card-img{
    width: 160px !important;
    height: 160px !important;

    object-fit: cover;

    border-radius: 28px;

    border: 4px solid rgba(255,255,255,0.5);

    box-shadow:
    0 18px 35px rgba(0,0,0,0.14),
    0 0 30px rgba(255,107,0,0.12);

    transition: 0.45s ease;
}

.sm-card:hover .sm-card-img{
    transform: scale(1.08) rotate(-2deg);
}

/* ===== INFO ===== */

.sm-card-info{
    position: relative;
    z-index: 2;
}

.sm-card-info h4{
    color: #ff6b00;

    font-size: 0.8rem;

    text-transform: uppercase;

    letter-spacing: 2px;

    font-weight: 800;

    margin-bottom: 10px;
}

.sm-card-info h3{
    font-size: 2rem !important;

    color: #111;

    font-weight: 900;

    letter-spacing: -1px;
}

.sm-card-meta{
    color: #555 !important;

    font-weight: 600;

    line-height: 1.7;
}

/* ===== STARS ===== */

.rating{
    color: #ffb400;

    font-size: 1rem;

    letter-spacing: 2px;

    margin: 8px 0;
}

/* ===== ADD BUTTON ===== */

.btn-primary{
    border: none !important;

    background: linear-gradient(135deg, #ff6b00, #ff9500) !important;

    border-radius: 18px !important;

    font-weight: 800 !important;

    letter-spacing: 1px;

    box-shadow:
    0 14px 30px rgba(255,107,0,0.25);

    transition: 0.35s ease;
}

.btn-primary:hover{
    transform: translateY(-5px) scale(1.05);

    box-shadow:
    0 20px 40px rgba(255,107,0,0.35);
}

/* ===== EMPTY ===== */

.sm-card p{
    color: #666 !important;

    font-weight: 600;
}

/* ===== RESPONSIVE ===== */

@media(max-width: 900px){

    .container h1{
        font-size: 2.7rem !important;
    }

    .product-grid{
        grid-template-columns: 1fr;
    }

    .sm-card a{
        flex-direction: column;
        text-align: center;
    }

    .sm-card-img{
        width: 180px !important;
        height: 180px !important;
        margin: auto;
    }

    .btn-primary{
        position: relative !important;
        bottom: auto !important;
        right: auto !important;
        margin: 20px auto 0;
        display: flex;
        justify-content: center;
        width: fit-content;
    }
}
.footer-brand,
.footer-brand * {
    color: #ffffff !important;
}

.footer-logo {
    color: #ffffff !important;
}

.footer-desc {
    color: rgba(255,255,255,0.75) !important;
}
.sm-card{
    padding-bottom: 90px !important;
}

/* footer fix you already had */
.footer-brand,
.footer-brand * {
    color: #ffffff !important;
}

.footer-logo {
    color: #ffffff !important;
}

.footer-desc {
    color: rgba(255,255,255,0.75) !important;
}
<style>

/* ===================================
   GAMEGEAR ULTRA PREMIUM STORE CSS
=================================== */

/* ===== BODY ===== */

body{
    background:
    radial-gradient(circle at top left, rgba(255,107,0,0.12), transparent 26%),
    radial-gradient(circle at bottom right, rgba(0,153,255,0.10), transparent 28%),
    linear-gradient(135deg, #f5f7ff 0%, #eef2ff 45%, #ffffff 100%);
    
    overflow-x: hidden;
}

/* ===== FLOATING GLOW ===== */

.main-wrapper::before{
    content: "";
    position: fixed;
    width: 550px;
    height: 550px;
    background: radial-gradient(circle, rgba(255,107,0,0.10), transparent 70%);
    top: -250px;
    left: -180px;
    z-index: -1;
}

.main-wrapper::after{
    content: "";
    position: fixed;
    width: 450px;
    height: 450px;
    background: radial-gradient(circle, rgba(0,153,255,0.08), transparent 70%);
    bottom: -250px;
    right: -150px;
    z-index: -1;
}

/* ===== HEADER ===== */

.container h1{
    font-size: 4rem !important;
    font-weight: 900;
    letter-spacing: -2px;
    color: #111;
    line-height: 1;
}

/* ===== TAGLINE ===== */

.tagline{
    padding: 12px 22px;
    border-radius: 60px;
    background: rgba(255,255,255,0.72);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.45);
    color: #ff6b00;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06),
    inset 0 1px 0 rgba(255,255,255,0.5);
}

/* ===== SEARCH BOX ===== */

form{ position: relative; }

form input{
    width: 100% !important;
    padding: 18px 60px 18px 28px !important;
    border-radius: 60px !important;
    border: 1px solid rgba(255,255,255,0.4) !important;
    background: rgba(255,255,255,0.72) !important;
    backdrop-filter: blur(20px);
    font-size: 0.96rem;
    font-weight: 600;
    color: #111;
    transition: 0.35s ease;
}

form input:focus{
    transform: scale(1.02);
    border-color: rgba(255,107,0,0.35) !important;
    box-shadow: 0 18px 40px rgba(255,107,0,0.12);
}

/* ===== PRODUCT GRID ===== */

.product-grid{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
    gap: 35px;
}

/* ===== PRODUCT CARD ===== */

.sm-card{
    position: relative !important;
    overflow: hidden;
    border-radius: 35px;
    background: rgba(255,255,255,0.72);
    backdrop-filter: blur(24px);
    border: 1px solid rgba(255,255,255,0.45);
    box-shadow: 0 20px 45px rgba(0,0,0,0.08);
    transition: 0.45s ease;
    padding-bottom: 90px !important;
}

/* ===== IMAGE ===== */

.sm-card-img{
    width: 160px !important;
    height: 160px !important;
    object-fit: cover;
    border-radius: 28px;
    border: 4px solid rgba(255,255,255,0.5);
}

/* ===== INFO ===== */

.sm-card-info h4{
    color: #ff6b00;
    font-size: 0.8rem;
    font-weight: 800;
}

/* ✅ FIXED PRICE SIZE HERE */
.sm-card-info h3{
    font-size: 1.25rem !important;   /* 🔥 reduced from 1.5–2rem */
    color: #111;
    font-weight: 900;
    letter-spacing: -1px;
    margin-bottom: 5px;
}

/* ===== BUTTON ===== */

.btn-primary{
    background: linear-gradient(135deg, #ff6b00, #ff9500) !important;
    border-radius: 18px !important;
    font-weight: 800 !important;
}

/* ===== RESPONSIVE ===== */

@media(max-width: 900px){
    .container h1{ font-size: 2.7rem !important; }

    .product-grid{ grid-template-columns: 1fr; }

    .sm-card-img{
        width: 180px !important;
        height: 180px !important;
    }
}

</style>
</head>

<body>
<div class="main-wrapper" style="min-height: 100vh;">

<?php include "component/navbar.php"; ?>
<?php $admin->sessionMessage(); ?>

<div class="container" style="margin-top: 60px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px;">
        <div>
            <span class="tagline" style="margin-bottom: 0;">Our Store</span>
            <h1 style="font-size: 3rem; font-weight: 900;"><?php echo $title; ?></h1>
        </div>

        <div style="max-width: 350px; width: 100%;">
            <form action="view_products.php" method="GET" style="position: relative; margin: 0;">
                <?php if($c_id): ?>
                    <input type="hidden" name="c_id" value="<?php echo htmlspecialchars($c_id); ?>">
                <?php endif; ?>

                <input type="text" name="search" placeholder="Search games..."
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                       style="width: 100%; background: #f5f5f5; border: none; padding: 15px 50px 15px 25px; border-radius: 50px; font-weight: 500;">

                <button type="submit" class="icon-circle"
                        style="position: absolute; right: 5px; top: 5px; background: transparent; border: none; cursor: pointer; padding: 0;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <div class="product-grid" style="margin-bottom: 100px;">
        <?php foreach($products as $prod): ?>
        <div class="sm-card">

            <a href="view_single_product.php?p_id=<?php echo $prod['p_id']; ?>"
               style="display: flex; gap: 20px; text-decoration: none; color: inherit; width: 100%;">

                <img src="../assets/images/<?php echo $prod['p_image']; ?>"
                     class="sm-card-img"
                     alt="<?php echo $prod['p_name']; ?>">

                <div class="sm-card-info" style="flex: 1;">
                    <h4>Details</h4>
                    <h3 style="font-size: 1.5rem; margin-bottom: 5px;">
                        ₹<?php echo number_format($prod['p_price'], 2); ?>
                    </h3>
                    <div class="rating">★★★★★</div>
                    <p class="sm-card-meta" style="font-size: 1rem; margin: 10px 0;">
                        <?php echo $prod['p_name']; ?>
                    </p>
                </div>
            </a>

            <a href="controller/cartController.php?add=<?php echo $prod['p_id']; ?>"
               class="btn btn-primary"
               style="padding: 10px 20px; font-size: 0.8rem; position: absolute; bottom: 25px; right: 25px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                ADD
            </a>

        </div>
        <?php endforeach; ?>

        <?php if(empty($products)): ?>
            <div class="sm-card" style="grid-column: span 4; justify-content: center; padding: 60px;">
                <p style="color: var(--text-muted); font-size: 1.1rem;">
                    No products found in this category.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "component/footer.php"; ?>

</div>
</body>
</html>