<?php
include "../../config.php";
$admin = new Admin();

if (isset($_POST['admin_login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $admin->ret("SELECT * FROM admins WHERE a_email = '$email'")->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($result) > 0) {
        $user = $result[0];
        if (password_verify($password, $user['a_password'])) { 
            $_SESSION['admin_id'] = $user['a_id'];
            $_SESSION['admin_name'] = $user['a_name'];
            $admin->redirect('../index');
        } else {
            $_SESSION['error_message'] = "Invalid Admin Credentials!";
            $admin->redirect("../login");
        }
    } else {
        $_SESSION['error_message'] = "Admin access denied!";
        $admin->redirect("../login");
    }
}
?>
