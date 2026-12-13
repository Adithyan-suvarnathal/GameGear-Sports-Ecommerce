<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['admin_id'])) {
    $admin->redirect('login');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | GameGare Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        
        .product-img-box {
            width: 55px; 
            height: 55px; 
            border-radius: 12px; 
            overflow: hidden; 
            border: 2px solid #fff; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.08); 
            background: #f8fafc; 
            display: flex; 
            align-items: center; 
            justify-content: center;
        }
        .product-img-box img {
            width: 100%; 
            height: 100%; 
            object-fit: cover;
        }
        .btn-delete {
            background: #fee2e2; 
            color: #ef4444; 
            padding: 8px 16px; 
            font-size: 0.85rem; 
            border-radius: 10px; 
            display: inline-flex; 
            align-items: center; 
            gap: 6px; 
            transition: all 0.2s ease;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-delete:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }
        .form-control {
            background: #f8fafc;
        }
        .form-control:focus {
            background: #fff;
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.1);
        }
        .glass-card-header {
            padding: 25px 30px; 
            border-bottom: 1px solid #f1f5f9; 
            background: #fff;
            border-radius: 24px 24px 0 0;
        }
        .stock-badge {
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .stock-in {
            background: #dcfce7;
            color: #166534;
        }
        .stock-out {
            background: #fee2e2;
            color: #991b1b;
        }
        .stock-low {
            background: #fef3c7;
            color: #92400e;
        }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .modal-content {
            background: white;
            width: 100%;
            max-width: 600px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            transform: translateY(20px);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .modal-overlay.active .modal-content {
            transform: translateY(0);
        }
        .modal-header {
            padding: 25px 30px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-close {
            background: #f1f5f9;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #64748b;
            transition: 0.2s;
        }
        .modal-close:hover {
            background: #fee2e2;
            color: #ef4444;
        }
        .modal-body {
            padding: 30px;
        }
        .btn-edit {
            background: #e0f2fe; 
            color: #0284c7; 
            padding: 8px 16px; 
            font-size: 0.85rem; 
            border-radius: 10px; 
            display: inline-flex; 
            align-items: center; 
            gap: 6px; 
            transition: all 0.2s ease;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-edit:hover {
            background: #0284c7;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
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
                    <h1 class="h1-title">Manage Products</h1>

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
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Add, view, and organize your game inventory.</p>
                </div>
            </div>
            
            <div class="glass-card" style="margin-bottom: 35px; padding: 0; overflow: hidden;">
                <div class="glass-card-header">
                    <h3 style="font-size: 1.2rem; color: var(--text-dark); display: flex; align-items: center; gap: 10px; margin: 0;">
    🏋️ Add New Product
</h3>
                </div>
                <div style="padding: 30px;">
                    <form action="controller/productController.php" method="POST" enctype="multipart/form-data">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Product Name</label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Nike Precision 7" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Category</label>
                                <select name="category" class="form-control" required style="cursor: pointer;">
                                    <option value="">Select Category</option>
                                    <?php
                                    $categories = $admin->ret("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
                                    foreach($categories as $cat) {
                                        echo "<option value='".$cat['c_id']."'>".$cat['c_name']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Price (₹)</label>
                                <input type="number" name="price" class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Stock</label>
                                <input type="number" name="stock" class="form-control" placeholder="0" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0; grid-column: span 2;">
                                <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Write a short description..." required style="resize: vertical;"></textarea>
                            </div>
                            <div class="form-group" style="margin-bottom: 0; grid-column: span 2;">
                                <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Product Image</label>
                                <input type="file" name="image" class="form-control" required style="padding: 9px 15px;">
                            </div>
                        </div>
                        <div style="margin-top: 25px; text-align: right;">
                            <button type="submit" name="add_product" class="btn btn-primary" style="width: auto; padding: 12px 40px; border-radius: 12px; font-size: 0.95rem; display: inline-flex;">
                                Add Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="glass-card" style="padding: 0; overflow: hidden;">
                <div class="glass-card-header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="font-size: 1.2rem; color: var(--text-dark); display: flex; align-items: center; gap: 10px; margin: 0;">
                        <div style="width: 35px; height: 35px; border-radius: 10px; background: #f1f5f9; display: flex; align-items: center; justify-content: center;">
                            <i class="ph ph-package" style="color: #475569; font-size: 1.2rem;"></i>
                        </div>
                        All Products
                    </h3>
                </div>
                <div class="table-container" style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 30px; width: 80px;">ID</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th style="text-align: right; padding-right: 30px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $products = $admin->ret("SELECT p.*, c.c_name FROM products p JOIN categories c ON p.c_id = c.c_id ORDER BY p.p_id DESC")->fetchAll(PDO::FETCH_ASSOC);
                            foreach($products as $prod):
                                $stockStatus = 'stock-in';
                                $stockText = $prod['p_stock'] . ' in stock';
                                if($prod['p_stock'] == 0) {
                                    $stockStatus = 'stock-out';
                                    $stockText = 'Out of stock';
                                } else if($prod['p_stock'] <= 5) {
                                    $stockStatus = 'stock-low';
                                    $stockText = $prod['p_stock'] . ' left (Low)';
                                }
                            ?>
                            <tr>
                                <td style="padding-left: 30px; font-weight: 700; color: #94a3b8; font-size: 0.9rem;">#<?php echo str_pad($prod['p_id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <div class="product-img-box">
                                            <img src="../assets/images/<?php echo htmlspecialchars($prod['p_image']); ?>" alt="<?php echo htmlspecialchars($prod['p_name']); ?>">
                                        </div>
                                        <div style="font-weight: 700; font-size: 1.05rem; color: #1e293b;"><?php echo htmlspecialchars($prod['p_name']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <span style="background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 6px; font-size: 0.85rem; font-weight: 600;">
                                        <?php echo htmlspecialchars($prod['c_name']); ?>
                                    </span>
                                </td>
                                <td style="font-weight: 700; color: var(--primary);">₹<?php echo number_format($prod['p_price'], 2); ?></td>
                                <td>
                                    <span class="stock-badge <?php echo $stockStatus; ?>">
                                        <?php echo $stockText; ?>
                                    </span>
                                </td>
                                <td style="text-align: right; padding-right: 30px;">
                                    <button type="button" class="btn-edit" style="margin-right: 10px; border: none; cursor: pointer;" 
                                            onclick="openEditModal('<?php echo $prod['p_id']; ?>', '<?php echo htmlspecialchars(addslashes($prod['p_name'])); ?>', '<?php echo $prod['c_id']; ?>', '<?php echo $prod['p_price']; ?>', '<?php echo $prod['p_stock']; ?>', '<?php echo htmlspecialchars(addslashes($prod['p_description'])); ?>')">
                                        <i class="ph ph-pencil-simple" style="font-size: 1.1rem;"></i> Edit
                                    </button>
                                    <a href="controller/productController.php?delete=<?php echo $prod['p_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="ph ph-trash" style="font-size: 1.1rem;"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($products)): ?>
                            <tr>
                                <td colspan='6' style='text-align: center; padding: 60px 20px; color: #94a3b8;'>
                                    <div style="width: 80px; height: 80px; border-radius: 50%; background: #f8fafc; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto;">
                                        <i class='ph ph-package' style='font-size: 2.5rem; color: #cbd5e1;'></i>
                                    </div>
                                    <p style="font-weight: 600; font-size: 1.1rem; color: #64748b; margin-bottom: 5px;">No products found</p>
                                    <p style="font-size: 0.9rem;">Start by adding a new product above.</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div class="modal-overlay" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 style="font-size: 1.2rem; color: var(--text-dark); display: flex; align-items: center; gap: 10px; margin: 0;">
                    <div style="width: 35px; height: 35px; border-radius: 10px; background: rgba(2,132,199,0.1); display: flex; align-items: center; justify-content: center;">
                        <i class="ph ph-pencil-simple" style="color: #0284c7; font-size: 1.2rem; font-weight: bold;"></i>
                    </div>
                    Edit Product
                </h3>
                <button class="modal-close" onclick="closeEditModal()">
                    <i class="ph ph-x" style="font-size: 1.2rem;"></i>
                </button>
            </div>
            <div class="modal-body">
                <form action="controller/productController.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="p_id" id="edit_p_id">
                    <input type="hidden" name="update_product" value="1">
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Product Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Category</label>
                            <select name="category" id="edit_category" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php
                                $categories = $admin->ret("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
                                foreach($categories as $cat) {
                                    echo "<option value='".$cat['c_id']."'>".$cat['c_name']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Price (₹)</label>
                            <input type="number" name="price" id="edit_price" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Stock</label>
                            <input type="number" name="stock" id="edit_stock" class="form-control" required>
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Description</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label style="color: #475569; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">Product Image <span style="color: #94a3b8; font-weight: 400;">(Optional)</span></label>
                            <input type="file" name="image" class="form-control" style="padding: 9px 15px;">
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                        <button type="button" class="btn" style="background: #f1f5f9; color: #475569; padding: 12px 25px; border-radius: 12px; font-size: 0.95rem; font-weight: 600; border: none; cursor: pointer;" onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="padding: 12px 30px; border-radius: 12px; font-size: 0.95rem; border: none; cursor: pointer;">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
   

    <script>
        function openEditModal(id, name, category, price, stock, description) {
            document.getElementById('edit_p_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_category').value = category;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_stock').value = stock;
            document.getElementById('edit_description').value = description;
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }
        
        document.getElementById('editModal').addEventListener('click', function(e) {
            if(e.target === this) {
                closeEditModal();
            }
        });
    </script>
</body>
</html>
