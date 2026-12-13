<?php
include "../config.php";
$admin = new Admin();

if(isset($_SESSION['u_id'])) {
    $admin->redirect('index');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | GameGear</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    background:#0b0c10;
    overflow:hidden;
}

/* LEFT BRAND SIDE */
.brand-side{
    flex:1;
    background: radial-gradient(circle at top left, #ff6b00, #ff9500);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:white;
    padding:40px;
}

.brand-logo{
    font-size:3rem;
    font-weight:900;
    letter-spacing:2px;
}

.brand-tag{
    margin-top:10px;
    opacity:0.9;
    text-align:center;
    max-width:300px;
}

/* RIGHT LOGIN SIDE */
.login-side{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#0f1115;
}

.login-box{
    width:100%;
    max-width:400px;
    padding:40px;
}

h2{
    color:white;
    font-size:2rem;
    margin-bottom:10px;
}

p{
    color:#aaa;
    margin-bottom:30px;
}

/* INPUTS */
input{
    width:100%;
    padding:15px;
    margin-bottom:15px;
    border:none;
    border-radius:12px;
    background:#1a1d24;
    color:white;
    outline:none;
}

input:focus{
    border:1px solid #ff6b00;
}

/* BUTTON */
button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#ff6b00,#ff9500);
    color:white;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
}

/* LINK */
a{
    color:#ff9500;
    text-decoration:none;
}

@media(max-width:768px){
    body{
        flex-direction:column;
    }
    .brand-side{
        display:none;
    }
}
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Outfit',sans-serif;
}

body{
    height:100vh;
    display:flex;
    overflow:hidden;
    background:#05060a;
}

/* =========================
   CINEMATIC BACKGROUND
========================= */

body::before,
body::after{
    content:"";
    position:absolute;
    width:600px;
    height:600px;
    border-radius:50%;
    filter:blur(90px);
    opacity:0.7;
    z-index:0;
    animation:float 8s ease-in-out infinite;
}

body::before{
    background:radial-gradient(circle,#ff6b00,transparent 60%);
    top:-150px;
    left:-120px;
}

body::after{
    background:radial-gradient(circle,#0066ff,transparent 60%);
    bottom:-150px;
    right:-120px;
    animation-delay:2s;
}

@keyframes float{
    0%,100%{transform:translateY(0) scale(1);}
    50%{transform:translateY(30px) scale(1.1);}
}

/* subtle dark overlay */
body{
    position:relative;
}
body::before,
body::after{
    mix-blend-mode:screen;
}

/* =========================
   LEFT BRAND PANEL
========================= */

.brand-side{
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    background:linear-gradient(135deg,#ff6b00,#ff9500);
    position:relative;
    overflow:hidden;
}

/* moving shine */
.brand-side::before{
    content:"";
    position:absolute;
    width:200%;
    height:200%;
    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.25),
        transparent
    );
    transform:rotate(25deg);
    animation:shine 6s linear infinite;
}

@keyframes shine{
    0%{left:-200%;}
    100%{left:200%;}
}

.brand-logo{
    font-size:3.5rem;
    font-weight:900;
    letter-spacing:3px;
    color:white;
    z-index:2;
}

.brand-tag{
    margin-top:10px;
    color:rgba(255,255,255,0.85);
    text-align:center;
    max-width:300px;
    z-index:2;
    font-weight:500;
}

/* =========================
   LOGIN SIDE
========================= */

.login-side{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#0b0c10;
    position:relative;
    z-index:2;
}

/* grid noise effect */
.login-side::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background-image:
        linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
    background-size:40px 40px;
    opacity:0.3;
}

.login-box{
    width:100%;
    max-width:420px;
    padding:45px;
    z-index:2;
}

h2{
    color:white;
    font-size:2.2rem;
    font-weight:900;
    margin-bottom:8px;
}

p{
    color:rgba(255,255,255,0.6);
    margin-bottom:25px;
}

/* =========================
   INPUTS
========================= */

input{
    width:100%;
    padding:16px;
    margin-bottom:15px;

    border:none;
    border-radius:14px;

    background:#151823;
    color:white;

    outline:none;
    transition:0.3s;
    border:1px solid transparent;
}

input:focus{
    border-color:#ff6b00;
    box-shadow:0 0 0 4px rgba(255,107,0,0.15);
    transform:translateY(-2px);
}

/* =========================
   BUTTON
========================= */

button{
    width:100%;
    padding:16px;

    border:none;
    border-radius:14px;

    background:linear-gradient(135deg,#ff6b00,#ff9500);
    color:white;

    font-weight:800;
    cursor:pointer;

    box-shadow:0 15px 40px rgba(255,107,0,0.25);
    transition:0.3s;
    letter-spacing:1px;
}

button:hover{
    transform:translateY(-3px) scale(1.02);
}

/* =========================
   LINKS
========================= */

a{
    color:#ff9500;
    text-decoration:none;
    font-weight:600;
}

a:hover{
    color:#ff6b00;
}

/* =========================
   MOBILE
========================= */

@media(max-width:768px){
    body{
        flex-direction:column;
    }

    .brand-side{
        display:none;
    }

    .login-box{
        padding:30px;
    }
}
</style>
</head>

<body>

<!-- LEFT BRAND PANEL -->
<div class="brand-side">
    <div class="brand-logo">GAMEGEAR</div>
    <div class="brand-tag">
        Premium sports gear marketplace for champions and athletes
    </div>
</div>

<!-- RIGHT LOGIN PANEL -->
<div class="login-side">
    <div class="login-box">

        <h2>Welcome Back</h2>
        <p>Login to continue your journey</p>

        <form action="controller/authController.php" method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="login">Sign In</button>
        </form>

        <p style="margin-top:20px;">
            New here? <a href="register.php">Create account</a>
        </p>

    </div>
</div>

</body>
</html>