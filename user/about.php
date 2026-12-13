<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About Us | GAMEGEAR</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

/* =========================================
                GLOBAL
========================================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Outfit',sans-serif;
}

body{
    background:
    radial-gradient(circle at top left, rgba(255,107,0,0.12), transparent 25%),
    radial-gradient(circle at bottom right, rgba(0,153,255,0.10), transparent 30%),
    linear-gradient(135deg,#f5f7ff,#eef2ff,#ffffff);

    overflow-x:hidden;
    color:#111;
}

/* =========================================
            FLOATING GLOW
========================================= */

body::before{
    content:"";

    position:fixed;

    width:600px;
    height:600px;

    border-radius:50%;

    background:radial-gradient(circle, rgba(255,107,0,0.10), transparent 70%);

    top:-250px;
    left:-200px;

    z-index:-1;

    animation:float1 10s ease-in-out infinite alternate;
}

body::after{
    content:"";

    position:fixed;

    width:500px;
    height:500px;

    border-radius:50%;

    background:radial-gradient(circle, rgba(0,153,255,0.08), transparent 70%);

    bottom:-220px;
    right:-150px;

    z-index:-1;

    animation:float2 12s ease-in-out infinite alternate;
}

@keyframes float1{
    100%{
        transform:translateY(40px) scale(1.1);
    }
}

@keyframes float2{
    100%{
        transform:translateY(-40px) scale(1.1);
    }
}

/* =========================================
                CONTAINER
========================================= */

.about-container{
    width:92%;
    max-width:1400px;

    margin:60px auto;
}

/* =========================================
                HERO
========================================= */

.about-hero{
    min-height:85vh;

    border-radius:45px;

    position:relative;

    overflow:hidden;

    display:flex;
    align-items:center;
    justify-content:center;

    text-align:center;

    padding:80px;

    background:
    linear-gradient(rgba(0,0,0,0.60), rgba(0,0,0,0.60)),
    url('https://images.unsplash.com/photo-1517649763962-0c623066013b?q=80&w=1600&auto=format&fit=crop') center/cover;
}

.about-hero-content{
    max-width:900px;

    position:relative;
    z-index:2;
}

.about-tag{
    display:inline-block;

    padding:12px 24px;

    border-radius:50px;

    background:rgba(255,255,255,0.12);

    border:1px solid rgba(255,255,255,0.18);

    backdrop-filter:blur(12px);

    color:white;

    font-size:0.85rem;
    font-weight:800;

    letter-spacing:1px;
}

.about-hero h1{
    font-size:6rem;

    font-weight:900;

    line-height:1;

    margin:30px 0;

    color:white;
}

.about-hero h1 span{
    background:linear-gradient(to right,#ff6b00,#ffb347);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.about-hero p{
    color:rgba(255,255,255,0.82);

    font-size:1.15rem;

    line-height:1.9;
}

/* =========================================
            GLASS SECTION
========================================= */

.glass-section{
    margin-top:80px;

    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));

    gap:35px;
}

.glass-card{
    background:rgba(255,255,255,0.72);

    backdrop-filter:blur(22px);

    border-radius:35px;

    padding:40px;

    border:1px solid rgba(255,255,255,0.45);

    box-shadow:0 20px 45px rgba(0,0,0,0.08);

    transition:0.4s ease;
}

.glass-card:hover{
    transform:translateY(-10px);
}

.glass-icon{
    width:80px;
    height:80px;

    border-radius:24px;

    background:linear-gradient(135deg,#ff6b00,#ff9500);

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:2rem;

    color:white;

    margin-bottom:25px;

    box-shadow:0 18px 35px rgba(255,107,0,0.25);
}

.glass-card h2{
    font-size:2rem;

    margin-bottom:20px;

    font-weight:800;
}

.glass-card p{
    color:#666;

    line-height:1.9;

    font-size:1rem;
}

/* =========================================
                STATS
========================================= */

.stats-section{
    margin-top:100px;

    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));

    gap:30px;
}

.stat-card{
    background:linear-gradient(135deg,#111,#1f1f1f);

    color:white;

    border-radius:35px;

    padding:50px 30px;

    text-align:center;

    box-shadow:0 20px 45px rgba(0,0,0,0.12);

    transition:0.4s ease;
}

.stat-card:hover{
    transform:translateY(-10px) scale(1.03);
}

.stat-card h1{
    font-size:4rem;

    margin-bottom:10px;

    background:linear-gradient(to right,#ff6b00,#ffb347);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.stat-card p{
    color:rgba(255,255,255,0.72);

    font-size:1rem;

    letter-spacing:1px;
}

/* =========================================
                WHY US
========================================= */

.why-section{
    margin-top:120px;

    background:rgba(255,255,255,0.70);

    backdrop-filter:blur(20px);

    border-radius:40px;

    padding:80px;

    border:1px solid rgba(255,255,255,0.45);

    box-shadow:0 20px 45px rgba(0,0,0,0.08);
}

.why-section h2{
    font-size:4rem;

    margin-bottom:25px;

    font-weight:900;
}

.why-section h2 span{
    color:#ff6b00;
}

.why-section p{
    color:#666;

    line-height:2;

    font-size:1.05rem;

    max-width:900px;
}

.why-grid{
    margin-top:50px;

    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));

    gap:25px;
}

.why-box{
    background:white;

    border-radius:30px;

    padding:35px;

    box-shadow:0 15px 35px rgba(0,0,0,0.05);

    transition:0.35s ease;
}

.why-box:hover{
    transform:translateY(-8px);
}

.why-box h3{
    margin-bottom:15px;

    font-size:1.4rem;

    font-weight:800;
}

.why-box p{
    font-size:0.95rem;

    line-height:1.8;
}

/* =========================================
                CTA
========================================= */

.cta-section{
    margin-top:120px;

    border-radius:45px;

    padding:100px 60px;

    text-align:center;

    background:
    linear-gradient(135deg,#111,#1f1f1f);
}

.cta-section h2{
    font-size:4rem;

    color:white;

    margin-bottom:25px;

    font-weight:900;
}

.cta-section p{
    color:rgba(255,255,255,0.72);

    font-size:1.1rem;

    line-height:1.9;

    max-width:800px;

    margin:auto;
}

.cta-btn{
    display:inline-block;

    margin-top:40px;

    padding:18px 40px;

    border-radius:20px;

    text-decoration:none;

    background:linear-gradient(135deg,#ff6b00,#ff9500);

    color:white;

    font-weight:800;

    box-shadow:0 18px 40px rgba(255,107,0,0.30);

    transition:0.35s ease;
}

.cta-btn:hover{
    transform:translateY(-6px) scale(1.05);
}

/* =========================================
                RESPONSIVE
========================================= */

@media(max-width:900px){

    .about-hero h1{
        font-size:3.8rem;
    }

    .why-section h2,
    .cta-section h2{
        font-size:2.8rem;
    }

    .why-section{
        padding:50px 30px;
    }

    .cta-section{
        padding:70px 30px;
    }
}

</style>
</head>

<body>

<div class="about-container">

    <!-- HERO -->

    <section class="about-hero">

        <div class="about-hero-content">

            <span class="about-tag">
                🏆 ABOUT GAMEGEAR
            </span>

            <h1>
                BUILT FOR <span>CHAMPIONS</span>
            </h1>

            <p>
                GAMEGEAR is a premium sports accessories platform crafted for athletes, gamers, fitness enthusiasts, and future legends. We combine elite-quality products with a modern luxury shopping experience designed to inspire greatness.
            </p>

        </div>

    </section>

    <!-- CARDS -->

    <section class="glass-section">

        <div class="glass-card">

            <div class="glass-icon">
                ⚡
            </div>

            <h2>
                Our Mission
            </h2>

            <p>
                To provide premium sports accessories and elite gear that empower athletes and fitness enthusiasts to push beyond limits and dominate their game.
            </p>

        </div>

        <div class="glass-card">

            <div class="glass-icon">
                🔥
            </div>

            <h2>
                Premium Quality
            </h2>

            <p>
                Every product in GAMEGEAR is carefully selected to deliver style, durability, comfort, and performance trusted by modern champions.
            </p>

        </div>

        <div class="glass-card">

            <div class="glass-icon">
                🏅
            </div>

            <h2>
                Why Choose Us
            </h2>

            <p>
                From gym accessories to football, basketball, and cricket collections — GAMEGEAR delivers a next-generation shopping experience with luxury aesthetics.
            </p>

        </div>

    </section>

    <!-- STATS -->

    <section class="stats-section">

        <div class="stat-card">
            <h1>10K+</h1>
            <p>HAPPY CUSTOMERS</p>
        </div>

        <div class="stat-card">
            <h1>500+</h1>
            <p>PREMIUM PRODUCTS</p>
        </div>

        <div class="stat-card">
            <h1>24/7</h1>
            <p>CUSTOMER SUPPORT</p>
        </div>

        <div class="stat-card">
            <h1>99%</h1>
            <p>POSITIVE FEEDBACK</p>
        </div>

    </section>

    <!-- WHY -->

    <section class="why-section">

        <h2>
            Why <span>GAMEGEAR?</span>
        </h2>

        <p>
            GAMEGEAR is more than a sports store. We are building a premium movement where performance meets luxury. Every design, every product, and every interaction is crafted to make athletes feel powerful, confident, and unstoppable.
        </p>

        <div class="why-grid">

            <div class="why-box">
                <h3>🏀 Elite Sports Gear</h3>
                <p>
                    High-quality products built for performance and durability.
                </p>
            </div>

            <div class="why-box">
                <h3>⚽ Luxury Experience</h3>
                <p>
                    Modern premium UI and smooth shopping experience like global brands.
                </p>
            </div>

            <div class="why-box">
                <h3>🏋️ Trusted Quality</h3>
                <p>
                    Carefully selected accessories for gym, football, cricket, and more.
                </p>
            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="cta-section">

        <h2>
            Ready To Level Up?
        </h2>

        <p>
            Join thousands of athletes and sports enthusiasts choosing GAMEGEAR for premium accessories and elite performance products.
        </p>

        <a href="index.php" class="cta-btn">
            EXPLORE STORE
        </a>

    </section>

</div>

</body>
</html>