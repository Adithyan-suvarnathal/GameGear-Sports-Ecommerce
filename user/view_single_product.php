<?php
include "../config.php";
$admin = new Admin();

if(!isset($_GET['p_id'])) {
    $admin->redirect('index');
}

$p_id = $_GET['p_id'];
$product_res = $admin->ret("SELECT p.*, c.c_name FROM products p JOIN categories c ON p.c_id = c.c_id WHERE p_id = '$p_id'")->fetchAll(PDO::FETCH_ASSOC);

if(count($product_res) == 0) {
    $admin->redirect('index');
}

$prod = $product_res[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $prod['p_name']; ?> | gamegare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main-wrapper" style="min-height: 100vh;">
        <?php include "component/navbar.php"; ?>
        <?php $admin->sessionMessage(); ?>

        <div class="container" style="margin-top: 60px; margin-bottom: 100px;">
            <div style="display: flex; gap: 60px; align-items: center;">
                <!-- Product Image Area -->
                <div style="flex: 1; background: #f9f9f9; border-radius: 40px; padding: 60px; display: flex; justify-content: center; align-items: center;">
                    <img src="../assets/images/<?php echo $prod['p_image']; ?>" style="width: 100%; max-width: 400px; height: auto; object-fit: contain;" alt="<?php echo $prod['p_name']; ?>">
                </div>

                <!-- Product Details Area -->
                <div style="flex: 1;">
                    <span class="tagline"><?php echo $prod['c_name']; ?></span>
                    <h1 style="font-size: 4rem; font-weight: 900; line-height: 1.1; margin-bottom: 20px;"><?php echo $prod['p_name']; ?></h1>
                    
                    <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
                        <h2 style="font-size: 3rem; font-weight: 800; color: var(--primary);">₹<?php echo number_format($prod['p_price'], 2); ?></h2>
                        <div class="rating" style="font-size: 1.2rem;">
                            ★★★★★ <span style="color: #bbb; font-weight: 400; font-size: 1rem;">(120+ Reviews)</span>
                        </div>
                    </div>

                    <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.8; margin-bottom: 40px;">
                        <?php echo $prod['p_description'] ?: "No description available for this premium title yet. Experience the ultimate gameplay with GameGare's elite collection."; ?>
                    </p>

                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 40px;">
                        <div style="background: #f1f5f9; padding: 15px 25px; border-radius: 50px; font-weight: 700;">
                            Stock: <?php echo $prod['p_stock']; ?> units
                        </div>
                        <div style="background: #fff8f3; color: #ff9d00; padding: 15px 25px; border-radius: 50px; font-weight: 700;">
                            Digital Delivery Available
                        </div>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <a href="controller/cartController.php?add=<?php echo $prod['p_id']; ?>" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 25px;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                            ADD TO CART
                        </a>
                        
                    </div>
                </div>
            </div>

            <!-- Features / Info section -->
            <div style="margin-top: 100px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
                <div class="sm-card" style="padding: 40px; flex-direction: column; align-items: flex-start; text-align: left;">
                    <div class="icon-circle" style="background: #eff6ff; color: #2563eb; border: none; margin-bottom: 20px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                    </div>
                    <h3 style="font-size: 1.4rem; margin-bottom: 10px;">Safe Packaging</h3>
                    <p style="color: var(--text-muted);">Every physical copy is triple-checked and safely packed.</p>
                </div>
                <div class="sm-card" style="padding: 40px; flex-direction: column; align-items: flex-start; text-align: left;">
                    <div class="icon-circle" style="background: #f0fdf4; color: #16a34a; border: none; margin-bottom: 20px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </div>
                    <h3 style="font-size: 1.4rem; margin-bottom: 10px;">Instant Unlock</h3>
                    <p style="color: var(--text-muted);">Digital keys are sent immediately after successful payment.</p>
                </div>
                <div class="sm-card" style="padding: 40px; flex-direction: column; align-items: flex-start; text-align: left;">
                    <div class="icon-circle" style="background: #fff7ed; color: #ea580c; border: none; margin-bottom: 20px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <h3 style="font-size: 1.4rem; margin-bottom: 10px;">Support 24/7</h3>
                    <p style="color: var(--text-muted);">Our experts are always here to help you set up your games.</p>
                </div>
            </div>
        </div>

        <?php include "component/footer.php"; ?>
    </div>
</body>
</html>
