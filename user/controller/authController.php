<?php
include "../../config.php";
$admin = new Admin();

// User Registration
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password_raw = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Strict Validation: Min 6 chars and at least one number
    if (strlen($password_raw) < 6 || !preg_match('~[0-9]~', $password_raw)) {
        $_SESSION['error_message'] = "Password must be at least 6 characters and contain a number!";
        $admin->redirect("../register");
        exit();
    }

    // Name Validation: Letters and spaces only
    if (!preg_match("/^[A-Za-z\s]+$/", $name)) {
        $_SESSION['error_message'] = "Name should only contain letters!";
        $admin->redirect("../register");
        exit();
    }

    // Phone Validation: Exactly 10 digits
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $_SESSION['error_message'] = "Please enter a valid 10-digit phone number!";
        $admin->redirect("../register");
        exit();
    }

    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $admin->ret("SELECT * FROM users WHERE u_email = '$email'")->fetchAll(PDO::FETCH_ASSOC);
    if (count($check) > 0) {
        $_SESSION['error_message'] = "Email already exists!";
        $admin->redirect("../register");
    } else {
        $query = "INSERT INTO users (u_name, u_email, u_password, u_phone, u_address) 
                  VALUES ('$name', '$email', '$password', '$phone', '$address')";
        $admin->cud($query, "Registration Successful! Please Login.");
        $admin->redirect("../login");
    }
}

// User Login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $admin->ret("SELECT * FROM users WHERE u_email = '$email'")->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($result) > 0) {
        $user = $result[0];
        if (password_verify($password, $user['u_password'])) {
            $_SESSION['u_id'] = $user['u_id'];
            $_SESSION['u_name'] = $user['u_name'];
            $admin->redirect("../index");
        } else {
            $_SESSION['error_message'] = "Invalid Password!";
            $admin->redirect("../login");
        }
    } else {
        $_SESSION['error_message'] = "User not found!";
        $admin->redirect("../login");
    }
}
?>
