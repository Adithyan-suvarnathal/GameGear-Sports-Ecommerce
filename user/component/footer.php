
<footer style="padding: 60px 0; border-top: 1px solid #f0f0f0; text-align: center; margin-top: 50px;">
    <footer class="gg-footer">

    <div class="footer-glow footer-glow-1"></div>
    <div class="footer-glow footer-glow-2"></div>

    <div class="container">

        <div class="footer-brand">

            <h1 class="footer-logo">
                <span class="logo-box">GG</span>
                GAMEGEAR
            </h1>

            <p class="footer-desc">
                Premium sports accessories destination built for champions, athletes, and legends. Elevating your performance with elite gear and next-level style.
            </p>

        </div>

        <div class="footer-links">

            <a href="about.php">About</a>
           
            <a href="terms.php">Terms</a>
            <a href="privacy.php">Privacy</a>

        </div>

        <div class="footer-socials">

        

        </div>

        <div class="footer-bottom">
            © <?php echo date('Y'); ?> GAMEGEAR — ALL RIGHTS RESERVED
        </div>

    </div>

</footer>

<style>

/* =========================================
            GAMEGEAR FOOTER
========================================= */

.gg-footer{

    position:relative;

    overflow:hidden;

    margin-top:100px;

    padding:90px 0 45px;

    background:
    linear-gradient(
        135deg,
        rgba(12,12,18,0.98),
        rgba(18,18,26,0.96)
    );

    border-top:
    1px solid rgba(255,255,255,0.06);

    backdrop-filter:blur(20px);
}

/* =========================================
            GLOW EFFECTS
========================================= */

.footer-glow{

    position:absolute;

    border-radius:50%;

    filter:blur(80px);

    z-index:0;
}

.footer-glow-1{

    width:320px;
    height:320px;

    background:
    rgba(255,107,0,0.18);

    top:-120px;
    left:-80px;
}

.footer-glow-2{

    width:260px;
    height:260px;

    background:
    rgba(0,140,255,0.12);

    bottom:-100px;
    right:-60px;
}

/* =========================================
            CONTAINER
========================================= */

.gg-footer .container{

    position:relative;

    z-index:2;

    width:90%;

    margin:auto;

    text-align:center;
}

/* =========================================
                LOGO
========================================= */

.footer-logo{

    display:flex;

    align-items:center;

    justify-content:center;

    gap:16px;

    font-size:2.4rem;

    font-weight:900;

    letter-spacing:-1px;

    margin-bottom:22px;

    color:white;
}

.logo-box{

    width:62px;
    height:62px;

    border-radius:18px;

    display:flex;

    align-items:center;

    justify-content:center;

    background:
    linear-gradient(
        135deg,
        #ff6b00,
        #ff9500
    );

    color:white;

    font-size:1.2rem;

    font-weight:900;

    transform:rotate(-8deg);

    box-shadow:
    0 18px 40px rgba(255,107,0,0.35);

    transition:0.4s ease;
}

.footer-logo:hover .logo-box{

    transform:
    rotate(0deg)
    scale(1.08);
}

/* =========================================
            DESCRIPTION
========================================= */

.footer-desc{

    max-width:700px;

    margin:auto auto 40px;

    color:
    rgba(255,255,255,0.65);

    font-size:1rem;

    line-height:1.9;
}

/* =========================================
            LINKS
========================================= */

.footer-links{

    display:flex;

    justify-content:center;

    flex-wrap:wrap;

    gap:34px;

    margin-bottom:38px;
}

.footer-links a{

    position:relative;

    text-decoration:none;

    color:white;

    font-size:0.95rem;

    font-weight:700;

    letter-spacing:0.5px;

    transition:0.35s ease;
}

/* ===== UNDERLINE ===== */

.footer-links a::after{

    content:"";

    position:absolute;

    left:0;
    bottom:-8px;

    width:0%;

    height:3px;

    border-radius:20px;

    background:
    linear-gradient(
        to right,
        #ff6b00,
        #ffb347
    );

    transition:0.35s ease;
}

.footer-links a:hover{

    color:#ffb347;

    transform:translateY(-3px);
}

.footer-links a:hover::after{
    width:100%;
}

/* =========================================
            SOCIAL ICONS
========================================= */

.footer-socials{

    display:flex;

    justify-content:center;

    gap:18px;

    margin-bottom:45px;
}

.footer-socials a{

    width:52px;
    height:52px;

    border-radius:18px;

    display:flex;

    align-items:center;

    justify-content:center;

    text-decoration:none;

    color:white;

    font-size:1.2rem;

    background:
    rgba(255,255,255,0.06);

    border:
    1px solid rgba(255,255,255,0.08);

    transition:0.4s ease;

    backdrop-filter:blur(10px);
}

.footer-socials a:hover{

    transform:
    translateY(-8px)
    scale(1.08);

    background:
    linear-gradient(
        135deg,
        #ff6b00,
        #ff9500
    );

    box-shadow:
    0 20px 40px rgba(255,107,0,0.35);
}

/* =========================================
            BOTTOM TEXT
========================================= */

.footer-bottom{

    padding-top:30px;

    border-top:
    1px solid rgba(255,255,255,0.06);

    color:
    rgba(255,255,255,0.38);

    font-size:0.82rem;

    letter-spacing:2px;

    font-weight:700;
}

/* =========================================
            RESPONSIVE
========================================= */

@media(max-width:768px){

    .footer-logo{

        font-size:1.9rem;

        flex-direction:column;
    }

    .footer-links{

        gap:20px;
    }

    .footer-desc{

        font-size:0.92rem;
    }

    .logo-box{

        width:56px;
        height:56px;
    }
}

</style>
    
</footer>
