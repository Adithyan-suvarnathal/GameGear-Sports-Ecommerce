<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['u_id'])) {
    $admin->redirect('login');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback | GameGare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        .star-rating input {
            display: none;
        }
        .star-rating label {
            font-size: 2.5rem;
            color: #e2e8f0;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #ffb800;
            transform: scale(1.1);
        }
        .star-rating label:active {
            transform: scale(0.9);
        }
        <style>

/* =========================================
        ABSOLUTE CINEMA FEEDBACK PAGE
========================================= */

@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

*{
    font-family: 'Outfit', sans-serif;
    box-sizing: border-box;
}

/* =========================================
                BODY
========================================= */

body{
    min-height: 100vh;
    overflow-x: hidden;

    background:
    radial-gradient(circle at top left, rgba(255,107,0,0.14), transparent 25%),
    radial-gradient(circle at top right, rgba(255,0,140,0.10), transparent 24%),
    radial-gradient(circle at bottom right, rgba(0,153,255,0.10), transparent 28%),
    linear-gradient(135deg, #f4f7ff 0%, #eef2ff 48%, #ffffff 100%);

    position: relative;
}

/* ===== FLOATING GLOW ORBS ===== */

body::before{
    content: "";

    position: fixed;

    width: 650px;
    height: 650px;

    border-radius: 50%;

    background: radial-gradient(circle, rgba(255,107,0,0.10), transparent 70%);

    top: -320px;
    left: -240px;

    animation: orb1 14s ease-in-out infinite alternate;

    z-index: -2;
}

body::after{
    content: "";

    position: fixed;

    width: 550px;
    height: 550px;

    border-radius: 50%;

    background: radial-gradient(circle, rgba(0,153,255,0.08), transparent 70%);

    bottom: -250px;
    right: -180px;

    animation: orb2 16s ease-in-out infinite alternate;

    z-index: -2;
}

@keyframes orb1{
    0%{
        transform: translateY(0px) scale(1);
    }
    100%{
        transform: translateY(40px) scale(1.15);
    }
}

@keyframes orb2{
    0%{
        transform: translateY(0px) scale(1);
    }
    100%{
        transform: translateY(-35px) scale(1.12);
    }
}

/* =========================================
            MAIN CONTAINER
========================================= */

.auth-container{
    display: flex;
    align-items: center;
    justify-content: center;

    padding: 80px 20px;

    position: relative;
}

/* =========================================
                GLASS CARD
========================================= */

.glass-card{
    width: 100%;
    max-width: 720px;

    position: relative;

    overflow: hidden;

    border-radius: 40px;

    padding: 55px;

    background: rgba(255,255,255,0.70);

    backdrop-filter: blur(30px);
    -webkit-backdrop-filter: blur(30px);

    border: 1px solid rgba(255,255,255,0.45);

    box-shadow:
    0 30px 70px rgba(0,0,0,0.10),
    inset 0 1px 0 rgba(255,255,255,0.6),
    0 0 50px rgba(255,107,0,0.06);

    animation: cardFloat 5s ease-in-out infinite;
}

/* ===== FLOATING EFFECT ===== */

@keyframes cardFloat{
    0%{
        transform: translateY(0px);
    }
    50%{
        transform: translateY(-8px);
    }
    100%{
        transform: translateY(0px);
    }
}

/* ===== GLOW EFFECT ===== */

.glass-card::before{
    content: "";

    position: absolute;

    width: 400px;
    height: 400px;

    border-radius: 50%;

    background: radial-gradient(circle, rgba(255,107,0,0.14), transparent 70%);

    top: -220px;
    right: -120px;
}

.glass-card::after{
    content: "";

    position: absolute;

    width: 300px;
    height: 300px;

    border-radius: 50%;

    background: radial-gradient(circle, rgba(0,153,255,0.10), transparent 70%);

    bottom: -180px;
    left: -100px;
}

/* =========================================
                TITLE
========================================= */

.h1-title{
    position: relative;
    z-index: 2;

    font-size: 3.5rem;

    font-weight: 900;

    text-align: center;

    line-height: 1.05;

    letter-spacing: -2px;

    margin-bottom: 18px;

    background: linear-gradient(to right, #111, #ff6b00);

    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ===== SUBTEXT ===== */

.glass-card p{
    position: relative;
    z-index: 2;

    color: #666 !important;

    font-size: 1.02rem;

    font-weight: 500;

    line-height: 1.8;
}

/* =========================================
            FORM ELEMENTS
========================================= */

form{
    position: relative;
    z-index: 2;
}

.form-group{
    margin-bottom: 28px;
}

.form-group label{
    display: block;

    margin-bottom: 14px;

    font-size: 1rem;

    font-weight: 700;

    color: #111;
}

/* =========================================
                TEXTAREA
========================================= */

.form-control{
    width: 100%;

    padding: 22px;

    border-radius: 24px;

    border: 1px solid rgba(255,255,255,0.45);

    background: rgba(255,255,255,0.72);

    backdrop-filter: blur(18px);

    font-size: 1rem;

    color: #111;

    resize: none;

    transition: 0.35s ease;

    box-shadow:
    0 12px 30px rgba(0,0,0,0.05),
    inset 0 1px 0 rgba(255,255,255,0.45);
}

/* ===== TEXTAREA FOCUS ===== */

.form-control:focus{
    outline: none;

    transform: scale(1.01);

    border-color: rgba(255,107,0,0.28);

    box-shadow:
    0 20px 45px rgba(255,107,0,0.12);
}

/* =========================================
            STAR RATING
========================================= */

.star-rating{
    display: flex;

    flex-direction: row-reverse;

    justify-content: center;

    gap: 14px;

    margin-bottom: 35px;
}

.star-rating input{
    display: none;
}

/* ===== STAR ===== */

.star-rating label{
    font-size: 3.2rem;

    color: #d8dee8;

    cursor: pointer;

    transition: 0.28s ease;

    filter: drop-shadow(0 5px 10px rgba(0,0,0,0.06));
}

/* ===== STAR HOVER ===== */

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input:checked ~ label{

    color: #ffb800;

    transform: translateY(-6px) scale(1.18);

    text-shadow:
    0 0 18px rgba(255,184,0,0.45),
    0 0 35px rgba(255,184,0,0.22);
}

.star-rating label:active{
    transform: scale(0.92);
}

/* =========================================
                BUTTON
========================================= */

.btn-primary{
    width: 100%;

    padding: 18px 28px !important;

    border: none;

    border-radius: 22px;

    background: linear-gradient(135deg, #ff6b00, #ff9500);

    color: white;

    font-size: 1rem;

    font-weight: 800;

    letter-spacing: 1px;

    cursor: pointer;

    position: relative;

    overflow: hidden;

    transition: 0.4s ease;

    box-shadow:
    0 20px 40px rgba(255,107,0,0.25);
}

/* ===== BUTTON SHINE ===== */

.btn-primary::before{
    content: "";

    position: absolute;

    width: 140%;
    height: 140%;

    background: linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.18),
        transparent
    );

    left: -150%;
    top: -20%;

    transform: rotate(15deg);

    transition: 0.55s ease;
}

.btn-primary:hover::before{
    left: 160%;
}

/* ===== BUTTON HOVER ===== */

.btn-primary:hover{
    transform: translateY(-6px) scale(1.02);

    box-shadow:
    0 30px 55px rgba(255,107,0,0.35),
    0 0 40px rgba(255,107,0,0.18);
}

/* =========================================
                RESPONSIVE
========================================= */

@media(max-width: 768px){

    .glass-card{
        padding: 38px 25px;
        border-radius: 30px;
    }

    .h1-title{
        font-size: 2.5rem;
    }

    .star-rating label{
        font-size: 2.6rem;
    }
}

</style>
    </style>
</head>
<body>
    <?php include "component/navbar.php"; ?>

    <div class="auth-container" style="min-height: 70vh;">
        <div class="glass-card">
            <h1 class="h1-title">We Value Your Feedback</h1>
            <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px;">Let us know how we can improve your gaming experience</p>
            
            <form action="controller/feedbackController.php" method="POST">
                <div class="form-group" style="text-align: center; margin-bottom: 10px;">
                    <label style="display: block; margin-bottom: 15px;">How would you rate your experience?</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5" checked><label for="star5" class="ph-fill ph-star"></label>
                        <input type="radio" id="star4" name="rating" value="4"><label for="star4" class="ph-fill ph-star"></label>
                        <input type="radio" id="star3" name="rating" value="3"><label for="star3" class="ph-fill ph-star"></label>
                        <input type="radio" id="star2" name="rating" value="2"><label for="star2" class="ph-fill ph-star"></label>
                        <input type="radio" id="star1" name="rating" value="1"><label for="star1" class="ph-fill ph-star"></label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Tell us more about it</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Share your thoughts here..." required></textarea>
                </div>
                <button type="submit" name="submit_feedback" class="btn btn-primary" style="margin-top: 10px;">Submit Feedback</button>
            </form>
        </div>
    </div>

    <?php include "component/footer.php"; ?>
</body>
</html>
