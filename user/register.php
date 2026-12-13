<?php
include "../config.php";
$admin = new Admin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | GameGear</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Outfit',sans-serif;
}

body{
    height:100vh;
    overflow:hidden;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#05060a;
    position:relative;
}

/* CINEMATIC FLOATING LIGHTS */
body::before,
body::after{
    content:"";
    position:absolute;
    width:600px;
    height:600px;
    border-radius:50%;
    filter:blur(100px);
    opacity:0.7;
    z-index:0;
    animation:float 8s ease-in-out infinite;
}

body::before{
    background:radial-gradient(circle,#ff6b00,transparent 60%);
    top:-200px;
    left:-150px;
}

body::after{
    background:radial-gradient(circle,#0066ff,transparent 60%);
    bottom:-200px;
    right:-150px;
    animation-delay:2s;
}

@keyframes float{
    0%,100%{transform:translateY(0) scale(1);}
    50%{transform:translateY(30px) scale(1.1);}
}

/* MAIN CARD */
.main-wrapper{
    position:relative;
    z-index:2;
    width:100%;
    max-width:1100px;
    display:flex;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 40px 120px rgba(0,0,0,0.6);
}

/* LEFT BRAND */
.brand{
    flex:1;
    background:linear-gradient(135deg,#ff6b00,#ff9500);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:white;
    padding:40px;
    position:relative;
}

.brand h1{
    font-size:3rem;
    font-weight:900;
    letter-spacing:3px;
}

.brand p{
    margin-top:10px;
    max-width:300px;
    text-align:center;
    opacity:0.9;
}

/* RIGHT FORM */
.form{
    flex:1;
    background:rgba(10,12,18,0.95);
    backdrop-filter:blur(20px);
    padding:50px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.form h2{
    color:white;
    font-size:2rem;
    margin-bottom:5px;
}

.form p{
    color:rgba(255,255,255,0.6);
    margin-bottom:25px;
}

/* INPUTS */
input, textarea{
    width:100%;
    padding:14px;
    margin-bottom:12px;
    border-radius:12px;
    border:1px solid transparent;
    background:#151823;
    color:white;
    outline:none;
    transition:0.3s;
}

textarea{
    resize:none;
    height:90px;
}

input:focus, textarea:focus{
    border-color:#ff6b00;
    box-shadow:0 0 0 4px rgba(255,107,0,0.15);
}

/* BUTTON */
button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#ff6b00,#ff9500);
    color:white;
    font-weight:800;
    cursor:pointer;
    transition:0.3s;
    margin-top:10px;
}

button:hover{
    transform:translateY(-3px) scale(1.02);
}

/* LINK */
a{
    color:#ff9500;
    text-decoration:none;
}

/* MOBILE */
@media(max-width:768px){
    .main-wrapper{
        flex-direction:column;
        max-width:90%;
    }
    .brand{
        display:none;
    }
}
/* GAMEGEAR LIGHT GLOW EFFECT */
.brand h1,
.form h2 {
    position: relative;
    display: inline-block;
    z-index: 2;
}

/* soft glow aura */
.brand h1::before,
.form h2::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 180%;
    height: 180%;
    background: radial-gradient(
        circle,
        rgba(255, 107, 0, 0.35),
        transparent 60%
    );
    filter: blur(25px);
    z-index: -1;
    opacity: 0.8;
    animation: glowPulse 3s ease-in-out infinite;
}

/* animated light pulse */
@keyframes glowPulse {
    0%, 100% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.6;
    }
    50% {
        transform: translate(-50%, -50%) scale(1.2);
        opacity: 1;
    }
}

</style>
</head>

<body>

<div class="main-wrapper">

    <!-- BRAND SIDE -->
    <div class="brand">
        <h1>GAMEGEAR</h1>
        <p>Join the elite sports ecosystem. Build your identity and start your journey.</p>
    </div>

    <!-- FORM SIDE -->
    <div class="form">

        <h2>Create Account</h2>
        <p>Start your premium journey</p>

        <form action="controller/authController.php" method="POST">

            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <textarea name="address" placeholder="Delivery Address"></textarea>

            <button type="submit" name="register">Create Account</button>
        </form>

        <p style="margin-top:15px;">
            Already have an account? <a href="login.php">Sign in</a>
        </p>

    </div>

</div>

</body>
</html>