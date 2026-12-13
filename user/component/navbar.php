<nav class="navbar">
    <div class="container" style="display:flex; align-items:center; justify-content:space-between;">

        <!-- LOGO -->
        <a href="index.php">
            <h1 class="header-logo" style="white-space: nowrap; display: inline-flex; align-items: center; gap: 10px; color: black; font-weight: 900;">
                <span class="logo-box">GG</span>
                GAMEGEAR
            </h1>
            <style>
footer .footer-brand,
footer .footer-brand h1,
footer .footer-brand p {
    color: white;
}
</style>
        </a>

        <!-- NAV LINKS + SEARCH -->
        <div class="nav-links" style="display:flex; align-items:center; gap:20px;">

            <a href="index.php">Home</a>
            <a href="view_category.php">Our Specials</a>
            <a href="feedback.php">Our Service</a>
            <a href="view_products.php">Store</a>

            <!-- 🔎 SEARCH BAR (HIDDEN ONLY ON view_products.php) -->
            <?php if(basename($_SERVER['PHP_SELF']) != 'view_products.php'): ?>

            <form action="view_products.php" method="GET"
                  style="display:flex; align-items:center;">

                <div style="display:flex; align-items:center; background:#f5f5f5; padding:6px 10px; border-radius:10px; gap:6px;">

                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>

                    <input type="text"
                           name="search"
                           placeholder="Search products..."
                           style="border:none; outline:none; background:transparent; width:140px; font-size:0.85rem;">

                </div>
            </form>

            <?php endif; ?>

        </div>

        <!-- ICONS -->
        <div class="nav-icons">

            <!-- CART -->
            <a href="cart.php" class="icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>

                <?php
                if(isset($_SESSION['u_id'])) {
                    $u_id = $_SESSION['u_id'];
                    $count = count($admin->ret("SELECT * FROM cart WHERE u_id = '$u_id'")->fetchAll(PDO::FETCH_ASSOC));
                    if($count > 0) echo "<span class='cart-badge'>$count</span>";
                }
                ?>
            </a>

            <!-- LOGIN / LOGOUT -->
            <?php if(isset($_SESSION['u_id'])): ?>
                <a href="controller/logout.php" class="icon-circle" style="background:#fff5f5; border-color:#ffdada;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f43f5e" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </a>
            <?php else: ?>
                <a href="login.php" class="icon-circle">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="7" r="4"></circle>
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    </svg>
                </a>
            <?php endif; ?>

        </div>

    </div>
</nav>