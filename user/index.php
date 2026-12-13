<?php
include "../config.php";
$admin = new Admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gamegare | Level Up Your World</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>

/* ===== MAIN PAGE BACKGROUND ===== */

body{
    background:
    radial-gradient(circle at top left, rgba(255,0,102,0.12), transparent 30%),
    radial-gradient(circle at bottom right, rgba(0,183,255,0.12), transparent 30%),
    linear-gradient(135deg, #f4f7ff 0%, #eef2ff 45%, #f8fbff 100%);
    min-height: 100vh;
    overflow-x: hidden;
}

/* ===== HERO SECTION ===== */

.hero{
    position: relative;
    overflow: hidden;
    border-radius: 40px;
    padding: 80px 70px;
    background:
    linear-gradient(135deg, rgba(20,20,35,0.96), rgba(10,10,20,0.96)),
    url('https://www.transparenttextures.com/patterns/cubes.png');
    box-shadow:
    0 30px 80px rgba(0,0,0,0.25),
    inset 0 1px 0 rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(20px);
}

/* ===== GLOW EFFECTS ===== */

.hero::before{
    content: "";
    position: absolute;
    width: 550px;
    height: 550px;
    background: radial-gradient(circle, rgba(255,107,0,0.30), transparent 70%);
    top: -180px;
    right: -100px;
    animation: pulseGlow 6s infinite alternate;
}

.hero::after{
    content: "";
    position: absolute;
    width: 450px;
    height: 450px;
    background: radial-gradient(circle, rgba(0,183,255,0.18), transparent 70%);
    bottom: -180px;
    left: -100px;
    animation: pulseGlow2 7s infinite alternate;
}

@keyframes pulseGlow{
    0%{
        transform: scale(1);
        opacity: 0.7;
    }
    100%{
        transform: scale(1.2);
        opacity: 1;
    }
}

@keyframes pulseGlow2{
    0%{
        transform: scale(1);
        opacity: 0.5;
    }
    100%{
        transform: scale(1.15);
        opacity: 0.9;
    }
}

/* ===== HERO CONTENT ===== */

.hero-content{
    position: relative;
    z-index: 5;
}

.tagline{
    display: inline-block;
    padding: 12px 22px;
    border-radius: 60px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.08);
    color: #ff9d00;
    font-weight: 700;
    letter-spacing: 1px;
    backdrop-filter: blur(14px);
    margin-bottom: 22px;
    box-shadow: 0 10px 30px rgba(255,157,0,0.15);
}

.hero-title{
    font-size: 4.5rem;
    line-height: 1.05;
    font-weight: 900;
    color: white;
    letter-spacing: -3px;
    margin-bottom: 24px;
    text-shadow: 0 15px 40px rgba(0,0,0,0.45);
}

.hero-title span{
    background: linear-gradient(to right, #ff6b00, #ffb347);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero-desc{
    font-size: 1.12rem;
    line-height: 1.9;
    color: rgba(255,255,255,0.72);
    max-width: 650px;
}

/* ===== BUTTONS ===== */

.hero-actions{
    display: flex;
    gap: 20px;
    margin-top: 40px;
    flex-wrap: wrap;
}

.btn{
    transition: 0.4s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.btn-primary{
    background: linear-gradient(135deg, #ff6b00, #ff9500);
    border: none;
    padding: 18px 34px;
    border-radius: 18px;
    color: white;
    font-weight: 800;
    letter-spacing: 1px;
    box-shadow: 0 20px 40px rgba(255,107,0,0.35);
}

.btn-primary:hover{
    transform: translateY(-6px) scale(1.05);
    box-shadow: 0 30px 60px rgba(255,107,0,0.45);
}

.btn-outline{
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    padding: 18px 32px;
    border-radius: 18px;
    color: white;
    font-weight: 700;
    backdrop-filter: blur(14px);
}

.btn-outline:hover{
    background: rgba(255,255,255,0.14);
    transform: translateY(-5px);
}

/* ===== FLOATING IMAGE ===== */

.hero-image-area{
    position: relative;
    z-index: 5;
}

.floating-img{
    width: 100%;
    max-width: 540px;
    border-radius: 35px;
    box-shadow:
    0 30px 70px rgba(0,0,0,0.45),
    0 0 40px rgba(255,107,0,0.18);
    animation: megaFloat 5s ease-in-out infinite;
    transition: 0.5s ease;
    border: 2px solid rgba(255,255,255,0.08);
}

.floating-img:hover{
    transform: scale(1.04) rotate(-1deg);
    box-shadow:
    0 40px 90px rgba(0,0,0,0.55),
    0 0 60px rgba(255,107,0,0.28);
}

@keyframes megaFloat{
    0%{
        transform: translateY(0px) rotate(-2deg);
    }
    50%{
        transform: translateY(-18px) rotate(2deg);
    }
    100%{
        transform: translateY(0px) rotate(-2deg);
    }
}

/* ===== PRODUCT SECTION ===== */

.section-title{
    font-size: 3rem;
    font-weight: 900;
    color: #111;
    margin: 80px 0 40px;
    position: relative;
    display: inline-block;
    letter-spacing: -2px;
}

.section-title::after{
    content: "";
    position: absolute;
    left: 0;
    bottom: -12px;
    width: 90px;
    height: 6px;
    border-radius: 50px;
    background: linear-gradient(to right, #ff6b00, #ffb347);
}

/* ===== RESPONSIVE ===== */

@media(max-width: 900px){

    .hero{
        padding: 50px 30px;
    }

    .hero-title{
        font-size: 3rem;
    }

    .floating-img{
        margin-top: 40px;
    }
}
/* =========================
   GAMEGEAR LUXURY HEADER CSS
========================= */

@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

*{
    font-family: 'Outfit', sans-serif;
}

/* ===== BODY BACKGROUND ===== */

body{
    background:
    radial-gradient(circle at top left, rgba(255,107,0,0.12), transparent 28%),
    radial-gradient(circle at bottom right, rgba(0,153,255,0.10), transparent 30%),
    linear-gradient(135deg, #f5f7ff, #eef2ff, #ffffff);
    overflow-x: hidden;
}

/* ===== NAVBAR ===== */

.navbar{
    width: 94%;
    margin: 22px auto;
    padding: 18px 0;
    position: sticky;
    top: 18px;
    z-index: 999;

    border-radius: 30px;

    background: rgba(255,255,255,0.70);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);

    border: 1px solid rgba(255,255,255,0.45);

    box-shadow:
    0 20px 45px rgba(0,0,0,0.08),
    inset 0 1px 0 rgba(255,255,255,0.5);

    overflow: hidden;
}

/* ===== GLOW EFFECTS ===== */

.navbar::before{
    content: "";
    position: absolute;
    width: 420px;
    height: 420px;
    background: radial-gradient(circle, rgba(255,107,0,0.18), transparent 70%);
    top: -240px;
    right: -120px;
}

.navbar::after{
    content: "";
    position: absolute;
    width: 320px;
    height: 320px;
    background: radial-gradient(circle, rgba(0,153,255,0.12), transparent 70%);
    bottom: -220px;
    left: -100px;
}

/* ===== FLEX ===== */

.navbar .container{
    width: 92%;
    margin: auto;

    display: flex;
    align-items: center;
    justify-content: space-between;

    position: relative;
    z-index: 2;
}

/* ===== LOGO ===== */

.nav-logo{
    position: relative;

    text-decoration: none;

    font-size: 2rem;
    font-weight: 900;
    letter-spacing: -1.5px;

    color: #111;

    display: flex;
    align-items: center;
    gap: 14px;

    transition: 0.35s ease;
}

/* ===== GG ICON ===== */

.nav-logo::before{
    content: "GG";

    width: 58px;
    height: 58px;

    border-radius: 18px;

    background: linear-gradient(135deg, #111, #2b2b2b);

    color: white;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 1.15rem;
    font-weight: 900;

    transform: rotate(-8deg);

    box-shadow:
    0 15px 30px rgba(0,0,0,0.25),
    0 0 30px rgba(255,107,0,0.18);

    transition: 0.4s ease;
}

/* ===== GAME TEXT ===== */

.nav-logo{
    background: linear-gradient(to right, #ff6b00, #ffb347, #111);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.nav-logo:hover{
    transform: scale(1.04);
}

.nav-logo:hover::before{
    transform: rotate(0deg) scale(1.08);
}

/* ===== LINKS ===== */

.nav-links{
    display: flex;
    align-items: center;
    gap: 42px;
}

.nav-links a{
    text-decoration: none;

    color: #111;

    font-size: 1rem;
    font-weight: 700;

    position: relative;

    transition: 0.35s ease;
}

/* ===== LINK UNDERLINE ===== */

.nav-links a::after{
    content: "";

    position: absolute;

    left: 0;
    bottom: -10px;

    width: 0%;
    height: 3px;

    border-radius: 20px;

    background: linear-gradient(to right, #ff6b00, #ffb347);

    transition: 0.35s ease;
}

.nav-links a:hover{
    color: #ff6b00;
    transform: translateY(-2px);
}

.nav-links a:hover::after{
    width: 100%;
}

/* ===== ICONS ===== */

.nav-icons{
    display: flex;
    align-items: center;
    gap: 14px;
}

/* ===== ICON BOX ===== */

.icon-circle{
    width: 52px;
    height: 52px;

    border-radius: 18px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(255,255,255,0.82);

    border: 1px solid rgba(255,255,255,0.5);

    box-shadow: 0 10px 25px rgba(0,0,0,0.06);

    position: relative;

    transition: 0.35s ease;

    cursor: pointer;

    text-decoration: none;

    color: #111;
}

.icon-circle:hover{
    transform: translateY(-6px) scale(1.05);

    background: linear-gradient(135deg, #ff6b00, #ff9500);

    box-shadow: 0 18px 40px rgba(255,107,0,0.35);
}

.icon-circle:hover svg{
    stroke: white;
}

/* ===== CART BADGE ===== */

.cart-badge{
    position: absolute;

    top: -5px;
    right: -5px;

    width: 23px;
    height: 23px;

    border-radius: 50%;

    background: linear-gradient(135deg, #ff3d3d, #ff6b6b);

    color: white;

    font-size: 0.72rem;
    font-weight: 800;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 2px solid white;

    box-shadow: 0 8px 20px rgba(255,61,61,0.35);
}

/* ===== MENU BUTTON ===== */

.nav-menu-btn{
    display: none;

    padding: 12px 20px;

    border-radius: 14px;

    background: linear-gradient(135deg, #ff6b00, #ff9500);

    color: white;

    font-weight: 800;

    cursor: pointer;

    box-shadow: 0 12px 30px rgba(255,107,0,0.3);
}

/* ===== RESPONSIVE ===== */

@media(max-width: 900px){

    .navbar{
        width: 92%;
    }

    .nav-links{
        display: none;
    }

    .nav-menu-btn{
        display: block;
    }

    .nav-logo{
        font-size: 1.5rem;
    }

    .nav-logo::before{
        width: 50px;
        height: 50px;
        font-size: 1rem;
    }

    .icon-circle{
        width: 46px;
        height: 46px;
    }
}
.hero-image-area{
    display:flex;
    justify-content:center;
}

.img-glass-wrapper{
    width:100%;
    max-width:540px;
    aspect-ratio:3/2;
    overflow:hidden;
    border-radius:35px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.08);
    box-shadow: 0 30px 70px rgba(0,0,0,0.35);
}

/* slider row */
.slider-track{
    display:flex;
    width:100%;
    height:100%;
    transition: transform 0.7s ease-in-out;
}

/* each image */
.slider-track img{
    width:100%;
    height:100%;
    flex-shrink:0;
    object-fit:cover;
}
.hero-image-area{
    display: flex;
    justify-content: center;
    align-items: center;
}

/* PERFECT FITTING GLASS CONTAINER */
.hero-img-wrapper{
    width: 100%;
    max-width: 480px;   /* 👈 smaller & tighter */
    aspect-ratio: 3 / 2;

    border-radius: 30px;
    overflow: hidden;

    box-shadow: 0 25px 60px rgba(0,0,0,0.25);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
}

/* image perfectly fills container */
.hero-img-wrapper img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: opacity 0.3s ease;
}
</style>
</head>

<body>
<div class="main-wrapper">

<?php include "component/navbar.php"; ?>
<?php $admin->sessionMessage(); ?>

<div class="container">

<section class="hero">

    <div class="hero-content">
        <span class="tagline">Premium Sports Gear Experience</span>

        <h1 class="hero-title">
            Gear Up Like a <span style="color: var(--primary);">Champion</span>
        </h1>

        <p class="hero-desc">
            Step into a premium sports gear experience with fast delivery, authentic brands, and performance-driven equipment built for winners.
        </p>

        <div class="hero-actions">
            <a href="view_products.php" class="btn btn-primary">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                EXPLORE GEAR
            </a>
            
        </div>
    </div>

    <!-- 🔥 HERO SLIDER -->
    <div class="hero-image-area">

    <div class="hero-img-wrapper">
        <img id="heroSlider"
             src="https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&q=80&w=1200&h=800"
             alt="Sports Gear">

        <script>
            const images = [
                "https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&q=80&w=1200&h=800",
                "https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&q=80&w=1200&h=800",
                "https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&q=80&w=1200&h=800",
                "https://images.unsplash.com/photo-1599058917765-a780eda07a3e?auto=format&fit=crop&q=80&w=1200&h=800",
                "https://images.unsplash.com/photo-1601333144130-8cbb312386b6?auto=format&fit=crop&q=80&w=1200&h=800"
            ];

            let i = 0;
            const slider = document.getElementById("heroSlider");

            setInterval(() => {
                i = (i + 1) % images.length;
                slider.style.opacity = 0;

                setTimeout(() => {
                    slider.src = images[i];
                    slider.style.opacity = 1;
                }, 300);

            }, 3000);
        </script>
    </div>

</div>

</section>

<h2 class="section-title">Best Titles</h2>

<div class="product-grid">

<?php
$products = $admin->ret("SELECT * FROM products ORDER BY p_id DESC LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
foreach($products as $prod):
?>

<div class="sm-card">
    <img src="../assets/images/<?php echo $prod['p_image']; ?>" class="sm-card-img" alt="<?php echo $prod['p_name']; ?>">
    <div class="sm-card-info">
        <h4>Details</h4>
        <h3>₹<?php echo number_format($prod['p_price'], 2); ?></h3>
        <div class="rating">★★★★★</div>
        <p class="sm-card-meta"><?php echo $prod['p_name']; ?></p>
        <a href="view_single_product.php?p_id=<?php echo $prod['p_id']; ?>"
           style="color: var(--primary); font-size: 0.8rem; font-weight: 700; margin-top: 10px; display: block;">
           View Details
        </a>
    </div>
</div>

<?php endforeach; ?>

<?php if(empty($products)): ?>
<div class="sm-card" style="grid-column: span 4; justify-content: center;">
    <p style="color: var(--text-muted);">
        Launch your first products in Admin Panel to see them here!
    </p>
</div>
<?php endif; ?>

</div>

</div>

<?php include "component/footer.php"; ?>

</div>
</body>
</html>
