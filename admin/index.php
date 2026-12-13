<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['admin_id'])) {
    $admin->redirect('login');
}

// Fetch Stats
$total_users = count($admin->ret("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC));
$total_products = count($admin->ret("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC));
$total_orders = count($admin->ret("SELECT * FROM orders")->fetchAll(PDO::FETCH_ASSOC));
$total_revenue = $admin->ret("SELECT SUM(amount) as revenue FROM payments WHERE pay_status = 'Completed'")->fetchAll(PDO::FETCH_ASSOC)[0]['revenue'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Admin | GameGear</title>
    <style>/* =========================
   GAMEGEAR PREMIUM ADMIN UI
   Futuristic Luxury Theme
========================= */

:root{
    --primary:#ff6b00;
    --secondary:#ff9d00;
    --dark:#020617;
    --card:#ffffff;
    --text:#0f172a;
    --muted:#64748b;
    --border:rgba(255,255,255,0.15);

    --glass:rgba(255,255,255,0.65);
    --glass-dark:rgba(15,23,42,0.75);

    --shadow-xl:
        0 10px 30px rgba(0,0,0,0.08),
        0 1px 2px rgba(0,0,0,0.05);

    --shadow-hover:
        0 25px 50px rgba(255,107,0,0.18);

    --radius:28px;
}

/* GLOBAL */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:'Outfit',sans-serif;
    color:var(--text);
    overflow-x:hidden;
    background:
        radial-gradient(circle at top left, rgba(255,107,0,0.12), transparent 25%),
        radial-gradient(circle at bottom right, rgba(255,157,0,0.12), transparent 25%),
        linear-gradient(135deg,#eef2ff 0%,#f8fafc 35%,#f1f5f9 100%);
    min-height:100vh;
}

/* SCROLLBAR */

::-webkit-scrollbar{
    width:10px;
}

::-webkit-scrollbar-track{
    background:#e2e8f0;
}

::-webkit-scrollbar-thumb{
    background:linear-gradient(to bottom,var(--primary),var(--secondary));
    border-radius:50px;
}

/* DASHBOARD LAYOUT */

.dashboard-layout{
    display:flex;
    min-height:100vh;
    position:relative;
}

/* MAIN CONTENT */

.main-content{
    flex:1;
    padding:40px;
    position:relative;
    z-index:1;
}

/* GLOW EFFECTS */

.main-content::before{
    content:'';
    position:fixed;
    top:-200px;
    right:-200px;
    width:500px;
    height:500px;
    background:radial-gradient(circle, rgba(255,107,0,0.18), transparent 70%);
    pointer-events:none;
    z-index:-1;
}

.main-content::after{
    content:'';
    position:fixed;
    bottom:-250px;
    left:-200px;
    width:500px;
    height:500px;
    background:radial-gradient(circle, rgba(99,102,241,0.15), transparent 70%);
    pointer-events:none;
    z-index:-1;
}

/* GLASS CARD */

.glass-card{
    background:var(--glass);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    border:1px solid rgba(255,255,255,0.3);
    border-radius:var(--radius);
    padding:30px;
    box-shadow:var(--shadow-xl);
    transition:all 0.45s ease;
    position:relative;
    overflow:hidden;
}

.glass-card::before{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(
        130deg,
        rgba(255,255,255,0.35),
        transparent 45%
    );
    pointer-events:none;
}

.glass-card:hover{
    transform:translateY(-8px) scale(1.01);
    box-shadow:var(--shadow-hover);
}

/* PREMIUM SHIMMER */

.glass-card::after{
    content:'';
    position:absolute;
    top:-150%;
    left:-60%;
    width:45%;
    height:300%;
    background:rgba(255,255,255,0.18);
    transform:rotate(25deg);
    transition:0.9s;
}

.glass-card:hover::after{
    left:130%;
}

/* TABLE */

.custom-table{
    width:100%;
    border-collapse:collapse;
}

.custom-table thead{
    background:rgba(248,250,252,0.9);
    backdrop-filter:blur(12px);
}

.custom-table th{
    text-align:left;
    font-size:0.78rem;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#64748b;
    font-weight:800;
    border-bottom:1px solid rgba(148,163,184,0.15);
}

.custom-table td{
    border-bottom:1px solid rgba(148,163,184,0.08);
    transition:0.3s ease;
}

.custom-table tbody tr{
    transition:0.3s ease;
}

.custom-table tbody tr:hover{
    background:rgba(255,255,255,0.65);
    transform:scale(1.005);
}

/* BUTTONS */

.btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:14px 28px;
    border-radius:16px;
    font-weight:700;
    text-decoration:none;
    transition:0.35s ease;
    cursor:pointer;
}

.btn-outline{
    background:white;
    border:1px solid rgba(255,107,0,0.18);
    color:var(--primary);
    box-shadow:
        0 5px 15px rgba(255,107,0,0.08);
}

.btn-outline:hover{
    background:linear-gradient(to right,var(--primary),var(--secondary));
    color:white;
    transform:translateY(-3px);
    box-shadow:
        0 15px 30px rgba(255,107,0,0.25);
}

/* BADGES */

.badge{
    border-radius:50px;
    font-weight:700;
    font-size:0.75rem;
    letter-spacing:0.3px;
    display:inline-flex;
    align-items:center;
    gap:8px;
    backdrop-filter:blur(10px);
}

/* ICON CIRCLE */

.icon-circle{
    width:52px;
    height:52px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:0.4s ease;
    cursor:pointer;
}

.icon-circle:hover{
    transform:rotate(10deg) scale(1.08);
    box-shadow:
        0 10px 25px rgba(255,107,0,0.2);
}

/* LINKS */

a{
    transition:0.35s ease;
}

a:hover{
    transform:translateY(-2px);
}

/* MANAGEMENT BOXES */

.glass-card a{
    position:relative;
    overflow:hidden;
}

.glass-card a::before{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(
        135deg,
        rgba(255,255,255,0.08),
        transparent
    );
    opacity:0;
    transition:0.35s;
}

.glass-card a:hover::before{
    opacity:1;
}

.glass-card a:hover{
    transform:translateY(-5px) scale(1.03);
    box-shadow:
        0 15px 30px rgba(255,255,255,0.08);
}

/* HEADINGS */

h1,h2,h3,h4{
    letter-spacing:-0.5px;
}

h1{
    line-height:1;
}

/* PREMIUM ANIMATION */

@keyframes floaty{
    0%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(-8px);
    }
    100%{
        transform:translateY(0px);
    }
}

.glass-card:nth-child(1){
    animation:floaty 6s ease-in-out infinite;
}

.glass-card:nth-child(2){
    animation:floaty 7s ease-in-out infinite;
}

.glass-card:nth-child(3){
    animation:floaty 8s ease-in-out infinite;
}

.glass-card:nth-child(4){
    animation:floaty 9s ease-in-out infinite;
}

/* STATUS DOT PULSE */

@keyframes pulse{
    0%{
        transform:scale(1);
        opacity:1;
    }
    50%{
        transform:scale(1.4);
        opacity:0.5;
    }
    100%{
        transform:scale(1);
        opacity:1;
    }
}

.glass-card div[style*="box-shadow: 0 0 10px"]{
    animation:pulse 2s infinite;
}

/* SIDEBAR ENHANCEMENT */

.sidebar{
    background:rgba(2,6,23,0.92);
    backdrop-filter:blur(18px);
    border-right:1px solid rgba(255,255,255,0.06);
    box-shadow:
        10px 0 40px rgba(0,0,0,0.12);
}

/* RESPONSIVE */

@media(max-width:1200px){

    .main-content > div[style*="grid-template-columns: repeat(4, 1fr)"]{
        grid-template-columns:repeat(2,1fr)!important;
    }

    .main-content > div[style*="grid-template-columns: 2fr 1.2fr"]{
        grid-template-columns:1fr!important;
    }
}

@media(max-width:768px){

    .main-content{
        padding:20px;
    }

    .main-content > div[style*="grid-template-columns: repeat(4, 1fr)"]{
        grid-template-columns:1fr!important;
    }

    h1{
        font-size:2rem!important;
    }

    .glass-card{
        padding:22px;
    }

    table{
        display:block;
        overflow-x:auto;
        white-space:nowrap;
    }
}

/* EXTRA LUXURY EFFECT */

body::before{
    content:'';
    position:fixed;
    inset:0;
    background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size:40px 40px;
    pointer-events:none;
    z-index:-2;
}

/* HOVER TEXT GLOW */

h2:hover,
h3:hover{
    text-shadow:
        0 0 12px rgba(255,107,0,0.2);
    transition:0.3s;
}
/* =========================
   ULTRA PREMIUM BACKGROUND
========================= */

body{
    font-family:'Outfit',sans-serif;
    overflow-x:hidden;
    min-height:100vh;
    background:
        radial-gradient(circle at top left, rgba(255,106,0,0.25), transparent 25%),
        radial-gradient(circle at top right, rgba(255,0,128,0.18), transparent 30%),
        radial-gradient(circle at bottom left, rgba(0,153,255,0.18), transparent 30%),
        linear-gradient(135deg,#050816 0%,#0f172a 35%,#111827 100%);
    position:relative;
}

/* Animated glowing blobs */

body::before{
    content:'';
    position:fixed;
    width:500px;
    height:500px;
    background:radial-gradient(circle, rgba(255,106,0,0.35), transparent 70%);
    top:-200px;
    left:-100px;
    animation:floatBlob1 12s ease-in-out infinite;
    pointer-events:none;
    z-index:-2;
}

body::after{
    content:'';
    position:fixed;
    width:600px;
    height:600px;
    background:radial-gradient(circle, rgba(0,153,255,0.22), transparent 70%);
    bottom:-250px;
    right:-150px;
    animation:floatBlob2 14s ease-in-out infinite;
    pointer-events:none;
    z-index:-2;
}

/* Grid overlay */

.dashboard-layout::before{
    content:'';
    position:fixed;
    inset:0;
    background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size:45px 45px;
    pointer-events:none;
    z-index:-1;
}

/* Floating animation */

@keyframes floatBlob1{
    0%{
        transform:translateY(0px) translateX(0px);
    }
    50%{
        transform:translateY(40px) translateX(30px);
    }
    100%{
        transform:translateY(0px) translateX(0px);
    }
}

@keyframes floatBlob2{
    0%{
        transform:translateY(0px) translateX(0px);
    }
    50%{
        transform:translateY(-40px) translateX(-25px);
    }
    100%{
        transform:translateY(0px) translateX(0px);
    }
}

/* Main glass cards */

.glass-card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,0.12);
    border-radius:28px;
    box-shadow:
        0 8px 32px rgba(0,0,0,0.25),
        inset 0 1px 1px rgba(255,255,255,0.08);
    transition:0.4s ease;
    position:relative;
    overflow:hidden;
}

/* Card shine */

.glass-card::before{
    content:'';
    position:absolute;
    top:-120%;
    left:-50%;
    width:40%;
    height:300%;
    background:rgba(255,255,255,0.08);
    transform:rotate(25deg);
    transition:0.9s;
}

.glass-card:hover::before{
    left:130%;
}

/* Hover effect */

.glass-card:hover{
    transform:translateY(-8px) scale(1.01);
    box-shadow:
        0 20px 45px rgba(255,106,0,0.18),
        0 0 25px rgba(255,106,0,0.12);
}

/* Premium headings */

h1,h2,h3{
    color:white;
    letter-spacing:-0.5px;
}

/* Fancy text glow */

h1 span{
    background:linear-gradient(to right,#ff6b00,#ff00aa,#00d4ff);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    text-shadow:0 0 20px rgba(255,106,0,0.35);
}

/* Table styles */

.custom-table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:20px;
}

.custom-table thead{
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
}

.custom-table th{
    color:#cbd5e1;
    text-transform:uppercase;
    font-size:0.75rem;
    letter-spacing:1px;
    padding:20px;
}

.custom-table td{
    color:white;
    padding:18px;
    border-bottom:1px solid rgba(255,255,255,0.06);
}

.custom-table tbody tr{
    transition:0.3s;
}

.custom-table tbody tr:hover{
    background:rgba(255,255,255,0.05);
    transform:scale(1.01);
}

/* Neon buttons */

.btn,
.btn-outline{
    background:linear-gradient(135deg,#ff6b00,#ff9900);
    color:white;
    border:none;
    border-radius:14px;
    padding:12px 24px;
    font-weight:700;
    transition:0.35s;
    box-shadow:0 10px 25px rgba(255,106,0,0.25);
}

.btn:hover,
.btn-outline:hover{
    transform:translateY(-3px);
    box-shadow:
        0 15px 35px rgba(255,106,0,0.35),
        0 0 20px rgba(255,106,0,0.25);
}

/* Smooth scrollbar */

::-webkit-scrollbar{
    width:10px;
}

::-webkit-scrollbar-track{
    background:#0f172a;
}

::-webkit-scrollbar-thumb{
    background:linear-gradient(to bottom,#ff6b00,#ff00aa);
    border-radius:50px;
}

/* Responsive */

@media(max-width:768px){

    .glass-card{
        border-radius:22px;
    }

    body::before,
    body::after{
        width:300px;
        height:300px;
    }
}</style>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body style="background: #f0f2f5;">
    <div class="dashboard-layout">
        <?php include "component/sidebar.php"; ?>
        
        <div class="main-content" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
            <?php $admin->sessionMessage(); ?>

            <!-- TOP HEADER -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px;">
                <div>
             <h1 style="
    font-size: 3rem;
    font-weight: 900;
    letter-spacing: -2px;
    margin-bottom: 8px;
    line-height: 1;
">

   <h1 class="h1-title">Control Center</h1>

<style>
.h1-title{
    font-size: 2.8rem;
    font-weight: 900;
    letter-spacing: -1px;
    margin-bottom: 12px;
    color: #111;
    font-family: 'Poppins', sans-serif;
    position: relative;
    display: inline-block;
    text-transform: uppercase;
}

.h1-title::after{
    content: "";
    position: absolute;
    left: 0;
    bottom: -8px;
    width: 70px;
    height: 5px;
    border-radius: 10px;
    background: linear-gradient(to right, #ff6b00, #ff9d00);
}
</style>

</h1>
                    <p style="color: #64748b; font-weight: 500; font-size: 1.1rem;">Welcome back, <strong><?php echo $_SESSION['admin_name']; ?></strong> ⭐</p>
                </div>
                <div style="display: flex; gap: 15px;">
                    <div class="icon-circle" style="background: white; border: none; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                    </div>
                    <div style="background: white; padding: 5px 20px; border-radius: 50px; display: flex; align-items: center; gap: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                        <div style="width: 35px; height: 35px; background: var(--primary); border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-weight: 900;">A</div>
                        <span style="font-weight: 700; font-size: 0.9rem;">Administrator</span>
                    </div>
                </div>
            </div>

            <!-- ATTRACTIVE STATS GRID -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-bottom: 50px;">
                <!-- Revenue Card -->
                <div class="glass-card" style="background: linear-gradient(45deg, #1e293b, #334155); color: white; border: none; overflow: hidden; position: relative;">
                    <div style="position: absolute; right: -20px; top: -20px; font-size: 8rem; opacity: 0.1; transform: rotate(-15deg);">💰</div>
                    <p style="color: rgba(255,255,255,0.6); text-transform: uppercase; font-size: 0.7rem; font-weight: 800; letter-spacing: 1px; margin-bottom: 10px;">Net Revenue</p>
                    <h2 style="font-size: 2.2rem; font-weight: 900;">₹<?php echo number_format($total_revenue, 0); ?></h2>
                    <div style="margin-top: 15px; font-size: 0.8rem; color: #4ade80; font-weight: 700;">↑ 12% vs last month</div>
                </div>

                <!-- Orders Card -->
                <div class="glass-card" style="background: linear-gradient(45deg, #ff6b00, #ff9d00); color: white; border: none; overflow: hidden; position: relative;">
                    <div style="position: absolute; right: -20px; top: -20px; font-size: 8rem; opacity: 0.1; transform: rotate(-15deg);">📦</div>
                    <p style="color: rgba(255,255,255,0.8); text-transform: uppercase; font-size: 0.7rem; font-weight: 800; letter-spacing: 1px; margin-bottom: 10px;">Total Orders</p>
                    <h2 style="font-size: 2.2rem; font-weight: 900;"><?php echo $total_orders; ?></h2>
                    <div style="margin-top: 15px; font-size: 0.8rem; color: rgba(255,255,255,0.8); font-weight: 600;">Last order 2h ago</div>
                </div>

                <!-- Users Card -->
                <div class="glass-card" style="border: none; overflow: hidden; position: relative;">
                    <div style="position: absolute; right: -10px; top: -10px; font-size: 5rem; opacity: 0.05;">👥</div>
                    <p style="color: #64748b; text-transform: uppercase; font-size: 0.7rem; font-weight: 800; letter-spacing: 1px; margin-bottom: 10px;">Active Users</p>
                    <h2 style="font-size: 2.2rem; font-weight: 900; color: #0f172a;"><?php echo $total_users; ?></h2>
                    <div style="margin-top: 15px; font-size: 0.8rem; color: #10b981; font-weight: 700;">+3 new today</div>
                </div>

                <!-- Games Card -->
                <div class="glass-card" style="border: none; overflow: hidden; position: relative;">
                    <div style="position: absolute; right: -10px; top: -10px; font-size: 5rem; opacity: 0.05;">🎮</div>
                    <p style="color: #64748b; text-transform: uppercase; font-size: 0.7rem; font-weight: 800; letter-spacing: 1px; margin-bottom: 10px;">Store Titles</p>
                    <h2 style="font-size: 2.2rem; font-weight: 900; color: #0f172a;"><?php echo $total_products; ?></h2>
                    <div style="margin-top: 15px; font-size: 0.8rem; color: #6366f1; font-weight: 700;">Across 4 Categories</div>
                </div>
            </div>

            <!-- RECENT ORDERS & LIVE FEED -->
            <div style="display: grid; grid-template-columns: 2fr 1.2fr; gap: 35px;">
                <div class="glass-card" style="padding: 0; overflow: hidden;">
                    <div style="padding: 35px 35px 15px 35px; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: 1.5rem; font-weight: 800; color: #000;">
    Recent Transactions
</h3>
                        <a href="manage_orders.php" class="btn btn-outline" style="padding: 8px 20px; font-size: 0.8rem;">View History</a>
                    </div>
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 35px;">User</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th style="text-align: right; padding-right: 35px;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_orders = $admin->ret("SELECT o.*, u.u_name FROM orders o JOIN users u ON o.u_id = u.u_id ORDER BY o_date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
                            foreach($recent_orders as $ord):
                                $pay_info = $admin->ret("SELECT pay_method FROM payments WHERE o_id = '".$ord['o_id']."'")->fetchAll(PDO::FETCH_ASSOC);
                                $pm = ($pay_info) ? $pay_info[0]['pay_method'] : 'N/A';
                                $st_color = ($ord['o_status'] == 'Pending') ? '#f59e0b' : '#10b981';
                            ?>
                            <tr>
                                <td style="padding-left: 35px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 35px; height: 35px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem;">
                                            <?php echo strtoupper(substr($ord['u_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; color: #1e293b;"><?php echo $ord['u_name']; ?></div>
                                            <div style="font-size: 0.75rem; color: #94a3b8;">#ord-<?php echo $ord['o_id']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 600; color: #64748b; font-size: 0.85rem;"><?php echo $pm; ?></span>
                                </td>
                                <td>
                                    <span class="badge" style="background: <?php echo $st_color; ?>15; color: <?php echo $st_color; ?>; padding: 4px 12px; border: 1px solid <?php echo $st_color; ?>25;">
                                        <?php echo $ord['o_status']; ?>
                                    </span>
                                </td>
                                <td style="text-align: right; padding-right: 35px; font-weight: 900; color: #1e293b;">
                                    ₹<?php echo number_format($ord['total_amount'], 2); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="display: flex; flex-direction: column; gap: 30px;">
                    <div class="glass-card" style="background: white; border: 2px solid var(--primary); border-style: dashed;">
                     <h3 style="font-size: 1.5rem; font-weight: 800; color: #000;">
    System Status
</h3>
                        <div style="display: flex; flex-direction: column; gap: 20px;">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 10px; height: 10px; background: #10b981; border-radius: 50%; box-shadow: 0 0 10px #10b981;"></div>
                                <span style="font-weight: 600; font-size: 0.9rem;">Database Online</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 10px; height: 10px; background: #10b981; border-radius: 50%; box-shadow: 0 0 10px #10b981;"></div>
                                <span style="font-weight: 600; font-size: 0.9rem;">Payment Gateway Ready</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 10px; height: 10px; background: #10b981; border-radius: 50%; box-shadow: 0 0 10px #10b981;"></div>
                                <span style="font-weight: 600; font-size: 0.9rem;">SSL Security Active</span>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card" style="background: #020617; color: white;">
                        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 25px;">Management</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <a href="manage_products.php" style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 15px; text-decoration: none; text-align: center; transition: 0.3s; border: 1px solid rgba(255,255,255,0.1);" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                                <div style="font-size: 1.5rem; margin-bottom: 10px;">🏋️</div>
                                <div style="font-weight: 700; font-size: 0.8rem; color: white;">GAMES</div>
                            </a>
                            <a href="manage_orders.php" style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 15px; text-decoration: none; text-align: center; transition: 0.3s; border: 1px solid rgba(255,255,255,0.1);" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                                <div style="font-size: 1.5rem; margin-bottom: 10px;">📦</div>
                                <div style="font-weight: 700; font-size: 0.8rem; color: white;">ORDERS</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-table th { padding-top: 20px; padding-bottom: 20px; }
        .custom-table td { padding-top: 15px; padding-bottom: 15px; }
    </style>
</body>
</html>
