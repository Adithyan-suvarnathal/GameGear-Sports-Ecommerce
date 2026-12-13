<?php
include "../../config.php";
$admin = new Admin();

// Delete User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM users WHERE u_id = '$id'";
    $admin->cud($query, "User deleted successfully!");
    $admin->redirect("../manage_users");
}
?>
