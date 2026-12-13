<?php
include "../config.php";
$admin = new Admin();

if(isset($_SESSION['admin_id'])) {
    $admin->redirect('index');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | GameGare</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background: #020617;">
    <?php $admin->sessionMessage(); ?>
    <div class="auth-container">
        <div class="glass-card" style="border: 1px solid var(--primary);">
            <h1 class="h1-title">Admin Portal</h1>
            <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px;">Manage the GameGare ecosystem</p>
            
            <form action="controller/adminAuthController.php" method="POST">
                <div class="form-group">
                    <label>Admin Email</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@gamegare.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="admin_login" class="btn btn-primary" style="background: var(--primary);">Login to Dashboard</button>
            </form>
        </div>
    </div>
</body>
</html>
