<?php
include "../../config.php";
$admin = new Admin();

// Update Order Status
if (isset($_POST['update_status'])) {
    $o_id = $_POST['o_id'];
    $status = $_POST['status'];

    $query = "UPDATE orders SET o_status = '$status' WHERE o_id = '$o_id'";
    $admin->cud($query, "Order status updated to $status!");
    $admin->redirect("../manage_orders");
}

// Delete Order
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM orders WHERE o_id = '$id'";
    $admin->cud($query, "Order deleted successfully!");
    $admin->redirect("../manage_orders");
}
?>
