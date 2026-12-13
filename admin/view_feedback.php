<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['admin_id'])) {
    $admin->redirect('login');
}

// Fetch feedback stats
$totalFeedback = $admin->ret("SELECT COUNT(*) as count FROM feedback")->fetch(PDO::FETCH_ASSOC)['count'];
$latestFeedback = $admin->ret("SELECT u.u_name FROM feedback f JOIN users u ON f.u_id = u.u_id ORDER BY f_id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC)['u_name'] ?? 'None';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Feedback | GameGare Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .feedback-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 25px;
        }
        .feedback-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            position: relative;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 20px;
            border: 1px solid rgba(241, 245, 249, 0.8);
        }
        .feedback-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border-color: rgba(255, 107, 0, 0.2);
        }
        .quote-icon {
            position: absolute;
            top: 25px;
            right: 30px;
            font-size: 2.5rem;
            color: rgba(255, 107, 0, 0.05);
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #64748b;
            font-size: 1rem;
            border: 2px solid #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .feedback-message {
            color: #475569;
            font-size: 1rem;
            line-height: 1.6;
            font-style: italic;
            flex-grow: 1;
        }
        .feedback-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }
        .feedback-date {
            font-size: 0.85rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-delete {
            background: #fee2e2; 
            color: #ef4444; 
            width: 35px;
            height: 35px;
            border-radius: 10px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }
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
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php include "component/sidebar.php"; ?>
        
        <div class="main-content">
            <?php $admin->sessionMessage(); ?>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;">
                <div>
                    <h1 class="h1-title">Feedback</h1>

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
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Hear what your customers are saying about GameGare.</p>
                </div>
            </div>

            <!-- Feedback Stats -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-bottom: 35px;">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(255, 107, 0, 0.1); color: var(--primary);">
                        <i class="ph ph-chat-centered-text"></i>
                    </div>
                    <div>
                        <p style="color: #64748b; font-size: 0.85rem; font-weight: 600; margin-bottom: 5px;">Total Feedbacks</p>
                        <h4 style="font-size: 1.5rem; color: #1e293b; margin: 0;"><?php echo $totalFeedback; ?></h4>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(2, 132, 199, 0.1); color: #0284c7;">
                        <i class="ph ph-user-focus"></i>
                    </div>
                    <div>
                        <p style="color: #64748b; font-size: 0.85rem; font-weight: 600; margin-bottom: 5px;">Latest From</p>
                        <h4 style="font-size: 1.2rem; color: #1e293b; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;"><?php echo $latestFeedback; ?></h4>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1); color: #16a34a;">
                        <i class="ph ph-trend-up"></i>
                    </div>
                    <div>
                        <p style="color: #64748b; font-size: 0.85rem; font-weight: 600; margin-bottom: 5px;">Community Mood</p>
                        <h4 style="font-size: 1.2rem; color: #1e293b; margin: 0;">Very Positive</h4>
                    </div>
                </div>
            </div>

            <div class="feedback-grid">
                <?php
                $feedbacks = $admin->ret("SELECT f.*, u.u_name FROM feedback f JOIN users u ON f.u_id = u.u_id ORDER BY f_date DESC")->fetchAll(PDO::FETCH_ASSOC);
                foreach($feedbacks as $fb):
                ?>
                <div class="feedback-card">
                    <i class="ph ph-quotes quote-icon"></i>
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($fb['u_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h4 style="margin: 0; color: #1e293b; font-weight: 700;"><?php echo htmlspecialchars($fb['u_name']); ?></h4>
                            <div style="display: flex; gap: 2px; margin-top: 2px;">
                                <?php 
                                $rating = $fb['f_rating'] ?? 5;
                                for($i=1; $i<=5; $i++) {
                                    $color = ($i <= $rating) ? "#ffb800" : "#e2e8f0";
                                    echo "<i class='ph-fill ph-star' style='color: $color; font-size: 0.85rem;'></i>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feedback-message">
                        "<?php echo htmlspecialchars($fb['f_message']); ?>"
                    </div>
                    
                    <div class="feedback-footer">
                        <div class="feedback-date">
                            <i class="ph ph-calendar-blank"></i>
                            <?php echo date('d M Y', strtotime($fb['f_date'])); ?>
                        </div>
                        <a href="controller/manageFeedbackController.php?delete=<?php echo $fb['f_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this feedback?')" title="Delete Feedback">
                            <i class="ph ph-trash"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if(empty($feedbacks)): ?>
            <div style='text-align: center; padding: 100px 20px; background: white; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);'>
                <div style="width: 80px; height: 80px; border-radius: 50%; background: #f8fafc; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <i class='ph ph-chat-centered-dots' style='font-size: 3rem; color: #cbd5e1;'></i>
                </div>
                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 10px;">No feedback yet</h3>
                <p style="color: #64748b; font-size: 1rem;">Customer feedback and reviews will appear here.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
