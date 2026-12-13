<div class="sidebar">
    <div style="padding: 20px 0; margin-bottom: 30px;">
        <h1 style="font-size: 1.8rem; font-weight: 900; letter-spacing: -1px; color: white;">GameGear <span style="color: var(--primary);">.</span></h1>
        <p style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 2px; font-weight: 700; margin-top: 5px;">Admin Portal</p>
    </div>
    
    <nav style="display: flex; flex-direction: column; gap: 8px;">
        <a href="index.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <span style="font-size: 1.2rem; margin-right: 10px;">📊</span> Dashboard
        </a>
        <a href="manage_category.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_category.php' ? 'active' : ''; ?>">
            <span style="font-size: 1.2rem; margin-right: 10px;">🏷️</span> Categories
        </a>
        <a href="manage_products.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_products.php' ? 'active' : ''; ?>">
            <span style="font-size: 1.2rem; margin-right: 10px;">🏋️</span> Products
        </a>
        <a href="manage_orders.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_orders.php' ? 'active' : ''; ?>">
            <span style="font-size: 1.2rem; margin-right: 10px;">📦</span> Orders
        </a>
        <a href="manage_payments.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_payments.php' ? 'active' : ''; ?>">
            <span style="font-size: 1.2rem; margin-right: 10px;">💳</span> Payments
        </a>
        <a href="manage_users.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : ''; ?>">
            <span style="font-size: 1.2rem; margin-right: 10px;">👥</span> Users
        </a>
        <a href="view_feedback.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'view_feedback.php' ? 'active' : ''; ?>">
            <span style="font-size: 1.2rem; margin-right: 10px;">💬</span> Feedback
        </a>
    </nav>

    <div style="margin-top: auto; padding-top: 30px;">
        <a href="controller/adminAuthController.php?logout=1" class="sidebar-link" style="color: #f43f5e; background: rgba(244, 63, 94, 0.1);">
            <span style="font-size: 1.2rem; margin-right: 10px;">🚪</span> Logout
        </a>
    </div>
</div>
