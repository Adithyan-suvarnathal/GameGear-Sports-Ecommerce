<?php
include "../../config.php";
$admin = new Admin();

if (!isset($_SESSION['u_id'])) {
    $admin->redirect('../login');
}

$u_id = $_SESSION['u_id'];

if (isset($_POST['place_order'])) {
    $total_amount = $_POST['total'];
    $pay_method = $_POST['pay_method'];
    $address = $_POST['address'];
    $ref_no = $_POST['ref_no'] ?? '';

    // 1. Create Order
    $query_order = "INSERT INTO orders (u_id, total_amount, o_status) VALUES ('$u_id', '$total_amount', 'Pending')";
    $admin->cud($query_order, "");
    
    // Get last inserted order id
    $order_res = $admin->ret("SELECT o_id FROM orders WHERE u_id = '$u_id' ORDER BY o_id DESC LIMIT 1")->fetchAll(PDO::FETCH_ASSOC);
    $o_id = $order_res[0]['o_id'];

    // 2. Add Payment Entry
    $pay_status = ($pay_method == 'COD') ? 'Pending' : 'Completed';
    $card_no = $_POST['card_no'] ?? '';
    $card_exp = $_POST['card_exp'] ?? '';
    
    $query_pay = "INSERT INTO payments (o_id, u_id, amount, pay_method, pay_ref_no, pay_card_no, pay_card_exp, pay_status) 
                  VALUES ('$o_id', '$u_id', '$total_amount', '$pay_method', '$ref_no', '$card_no', '$card_exp', '$pay_status')";
    $admin->cud($query_pay, "");

    // 3. Clear Cart and Update Stock (simplified for this task)
    $cart_items = $admin->ret("SELECT * FROM cart WHERE u_id = '$u_id'")->fetchAll(PDO::FETCH_ASSOC);
    foreach($cart_items as $item) {
        $p_id = $item['p_id'];
        $qty = $item['quantity'];
        
        // Update product stock
        $admin->cud("UPDATE products SET p_stock = p_stock - $qty WHERE p_id = '$p_id'", "");
    }

    $admin->cud("DELETE FROM cart WHERE u_id = '$u_id'", "Order Placed Successfully!");
    $admin->redirect("../orders");
}
?>
