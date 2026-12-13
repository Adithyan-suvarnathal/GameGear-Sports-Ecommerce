<?php
include "../../config.php";
$admin = new Admin();

// Check if user is logged in
if (!isset($_SESSION['u_id'])) {
    echo "<script>alert('Please login to add items to cart!'); window.location.href='../login.php';</script>";
    exit();
}

$u_id = $_SESSION['u_id'];

// Add to Cart
if (isset($_GET['add'])) {
    $p_id = $_GET['add'];
    
    // Check if already in cart
    $check = $admin->ret("SELECT * FROM cart WHERE u_id = '$u_id' AND p_id = '$p_id'")->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($check) > 0) {
        $query = "UPDATE cart SET quantity = quantity + 1 WHERE u_id = '$u_id' AND p_id = '$p_id'";
        $admin->cud($query, "Quantity updated in cart!");
    } else {
        $query = "INSERT INTO cart (u_id, p_id, quantity) VALUES ('$u_id', '$p_id', 1)";
        $admin->cud($query, "Added to cart!");
    }
    $admin->redirect("../cart");
}
if (isset($_GET['action']) && isset($_GET['id'])) {

    $cart_id = $_GET['id'];

    // INCREASE quantity
    if ($_GET['action'] == "increase") {

        $query = "UPDATE cart SET quantity = quantity + 1 WHERE cart_id = '$cart_id'";
        $admin->cud($query, "Quantity increased!");

    }

    // DECREASE quantity (never below 1)
    if ($_GET['action'] == "decrease") {

        $query = "UPDATE cart SET quantity = quantity - 1 
                  WHERE cart_id = '$cart_id' AND quantity > 1";
        $admin->cud($query, "Quantity decreased!");

    }

    $admin->redirect("../cart");
}
// Remove from Cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    $query = "DELETE FROM cart WHERE cart_id = '$id'";
    $admin->cud($query, "Item removed from cart!");
    $admin->redirect("../cart");
}

// Clear Cart
if (isset($_GET['clear'])) {
    $query = "DELETE FROM cart WHERE u_id = '$u_id'";
    $admin->cud($query, "Cart cleared!");
    $admin->redirect("../cart");
}
?>
