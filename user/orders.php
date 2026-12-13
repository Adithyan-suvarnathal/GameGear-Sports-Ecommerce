<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['u_id'])) {
    $admin->redirect('login');
}

$u_id = $_SESSION['u_id'];
$orders = $admin->ret("SELECT * FROM orders WHERE u_id = '$u_id' ORDER BY o_date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | gamegare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
</head>
<body>
    <div class="main-wrapper" style="min-height: 100vh;">
        <?php include "component/navbar.php"; ?>
        <?php $admin->sessionMessage(); ?>

        <div class="container" style="margin-top: 60px; margin-bottom: 100px;">
            <div style="margin-bottom: 50px;">
                <span class="tagline">Account</span>
                <h1 style="font-size: 3rem; font-weight: 900;">Order <span style="color: var(--primary);">History</span></h1>
            </div>

            <div class="orders-list">
                <?php
                foreach($orders as $row):
                    $payments = $admin->ret("SELECT * FROM payments WHERE o_id = '".$row['o_id']."'")->fetchAll(PDO::FETCH_ASSOC);
                    $pay = (count($payments) > 0) ? $payments[0] : null;
                    
                    $status_color = '#64748b';
                    if($row['o_status'] == 'Pending') $status_color = '#f59e0b';
                    if($row['o_status'] == 'Confirmed') $status_color = '#3b82f6';
                    if($row['o_status'] == 'Delivered') $status_color = '#10b981';
                ?>
                <div class="sm-card" style="margin-bottom: 25px; padding: 30px; display: grid; grid-template-columns: 1fr 2fr 1.5fr 1.5fr 1fr; align-items: center; gap: 20px;">
                    <div>
                        <h4 style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Order</h4>
                        <h3 style="font-size: 1.2rem; font-weight: 800;">#<?php echo $row['o_id']; ?></h3>
                    </div>
                    <div>
                        <h4 style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Placed On</h4>
                        <p style="font-weight: 600;"><?php echo date('d M, Y', strtotime($row['o_date'])); ?></p>
                    </div>
                    <div>
                        <h4 style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Amount</h4>
                        <h3 style="font-size: 1.4rem; font-weight: 900; color: var(--text-dark);">₹<?php echo number_format($row['total_amount'], 2); ?></h3>
                    </div>
                    <div>
                        <h4 style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Payment</h4>
                        <?php if($pay): ?>
                            <p style="font-weight: 700; font-size: 0.9rem; color: var(--primary);">
                                <?php echo $pay['pay_method']; ?> 
                                <span style="font-weight: 400; color: var(--text-muted); font-size: 0.8rem;">(<?php echo $pay['pay_status']; ?>)</span>
                            </p>
                            <?php if($pay['pay_ref_no']): ?>
                                <p style="font-size: 0.7rem; color: #bbb;">Ref: <?php echo $pay['pay_ref_no']; ?></p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p style="color: #999;">Not Set</p>
                        <?php endif; ?>
                    </div>
                    <div style="text-align: right;">
                        <span style="background: <?php echo $status_color; ?>15; color: <?php echo $status_color; ?>; padding: 8px 15px; border-radius: 50px; font-size: 0.8rem; font-weight: 900; text-transform: uppercase;">
                            <?php echo $row['o_status']; ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if(empty($orders)): ?>
                    <div class="sm-card" style="padding: 100px; justify-content: center; flex-direction: column; text-align: center; gap: 20px;">
                        <h2 style="font-size: 1.8rem;">No orders yet.</h2>
                        <a href="view_products.php" class="btn btn-primary" style="padding: 15px 40px; margin: 0 auto;">BROWSE STORE</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php include "component/footer.php"; ?>
    </div>
</body>
</html>
