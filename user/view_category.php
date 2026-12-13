<?php
include "../config.php";
$admin = new Admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | GAMEGEAR</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>

/* ===============================
   PREMIUM CATEGORY PAGE DESIGN
================================ */

/* ===== PAGE BACKGROUND ===== */

body{
    background:
    radial-gradient(circle at top left, rgba(255,107,0,0.12), transparent 25%),
    radial-gradient(circle at bottom right, rgba(0,153,255,0.10), transparent 28%),
    linear-gradient(135deg, #f5f7ff 0%, #eef2ff 50%, #ffffff 100%);
    overflow-x: hidden;
}

/* ===== SECTION HEADER ===== */

.container h1{
    font-size: 4rem !important;
    font-weight: 900;
    letter-spacing: -2px;
    color: #111;
    position: relative;
}

.container h1 span{
    background: linear-gradient(to right, #ff6b00, #ffb347);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ===== TAGLINE ===== */

.tagline{
    padding: 12px 22px;
    border-radius: 60px;
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.5);

    box-shadow:
    0 10px 25px rgba(0,0,0,0.06),
    inset 0 1px 0 rgba(255,255,255,0.5);

    color: #ff6b00;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ===== GRID ===== */

.product-grid{
    display: grid !important;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)) !important;
    gap: 35px !important;
}

/* ===== CATEGORY CARD ===== */

.sm-card{
    position: relative;

    overflow: hidden;

    display: flex;
    align-items: center;

    border-radius: 35px;

    background: rgba(255,255,255,0.72);

    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);

    border: 1px solid rgba(255,255,255,0.45);

    box-shadow:
    0 20px 45px rgba(0,0,0,0.08),
    inset 0 1px 0 rgba(255,255,255,0.4);

    transition: 0.45s ease;

    text-decoration: none;
}

/* ===== GLOW ===== */

.sm-card::before{
    content: "";

    position: absolute;

    width: 280px;
    height: 280px;

    background: radial-gradient(circle, rgba(255,107,0,0.16), transparent 70%);

    top: -140px;
    right: -100px;

    transition: 0.5s ease;
}

.sm-card::after{
    content: "";

    position: absolute;

    width: 220px;
    height: 220px;

    background: radial-gradient(circle, rgba(0,153,255,0.10), transparent 70%);

    bottom: -120px;
    left: -80px;
}

/* ===== HOVER ===== */

.sm-card:hover{
    transform: translateY(-14px) scale(1.02);

    box-shadow:
    0 35px 70px rgba(0,0,0,0.14),
    0 0 45px rgba(255,107,0,0.14);
}

.sm-card:hover::before{
    transform: scale(1.2);
}

/* ===== IMAGE ===== */

.sm-card-img{
    position: relative;
    z-index: 2;

    object-fit: cover;

    border-radius: 28px;

    border: 4px solid rgba(255,255,255,0.55);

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
    font-size: 0.82rem;
    color: #ff6b00;
    font-weight: 800;
    margin-bottom: 12px;
}

.sm-card-info h3{
    color: #111;
    font-weight: 900;
    letter-spacing: -1px;
    margin-bottom: 18px;
}

/* ===== VIEW COLLECTION ===== */

.sm-card-info div{
    transition: 0.35s ease;
}

.sm-card:hover .sm-card-info div{
    gap: 12px !important;
    letter-spacing: 0.5px;
}

/* ===== EMPTY STATE ===== */

.sm-card p{
    color: #666 !important;
    font-weight: 600;
}

/* ===== FLOATING ORBS ===== */

.main-wrapper::before{
    content: "";

    position: fixed;

    width: 500px;
    height: 500px;

    background: radial-gradient(circle, rgba(255,107,0,0.10), transparent 70%);

    top: -250px;
    left: -180px;

    z-index: -1;
}

.main-wrapper::after{
    content: "";

    position: fixed;

    width: 420px;
    height: 420px;

    background: radial-gradient(circle, rgba(0,153,255,0.08), transparent 70%);

    bottom: -220px;
    right: -120px;

    z-index: -1;
}

/* ===== RESPONSIVE ===== */

@media(max-width: 900px){

    .container h1{
        font-size: 2.7rem !important;
    }

    .product-grid{
        grid-template-columns: 1fr !important;
    }

    .sm-card{
        flex-direction: column;
        text-align: center;
    }

    .sm-card-img{
        width: 140px !important;
        height: 140px !important;
    }
}


</style>
</head>
<body>
    <div class="main-wrapper" style="min-height: 100vh;">
        <?php include "component/navbar.php"; ?>
        <?php $admin->sessionMessage(); ?>

        <div class="container" style="margin-top: 60px;">
            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 50px;">
                <span class="tagline" style="margin-bottom: 0;">Our Specials</span>
                <h1 style="font-size: 3rem; font-weight: 900;">Explore <span style="color: var(--primary);">Categories</span></h1>
            </div>
            
            <div class="product-grid" style="grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 100px;">
                <?php
                $categories = $admin->ret("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
                foreach($categories as $cat):
                ?>
                <a href="view_products.php?c_id=<?php echo $cat['c_id']; ?>" class="sm-card" style="padding: 30px; gap: 30px;">
                    <img src="../assets/images/<?php echo $cat['c_image']; ?>" class="sm-card-img" style="width: 120px; height: 120px;" alt="<?php echo $cat['c_name']; ?>">
                    <div class="sm-card-info" style="flex: 1;">
                        <h4 style="letter-spacing: 2px; text-transform: uppercase;">Category</h4>
                        <h3 style="font-size: 1.8rem; margin-bottom: 20px;"><?php echo $cat['c_name']; ?></h3>
                        <div style="display: flex; align-items: center; gap: 5px; color: var(--primary); font-weight: 700; font-size: 0.9rem;">
                            View Collection
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
                
                <?php if(empty($categories)): ?>
                    <div class="sm-card" style="grid-column: span 3; justify-content: center; padding: 60px;">
                        <p style="color: var(--text-muted); font-size: 1.1rem;">No categories have been added yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php include "component/footer.php"; ?>
    </div>
</body>
</html>
