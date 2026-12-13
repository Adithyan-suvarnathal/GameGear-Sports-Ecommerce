<?php
include "../../config.php";
$admin = new Admin();

if (!isset($_SESSION['u_id'])) {
    redirect('../login.php');
}

$u_id = $_SESSION['u_id'];

if (isset($_POST['submit_feedback'])) {
    $message = $_POST['message'];
    $rating = $_POST['rating'] ?? 5;
    
    // Proactively ensure the column exists
    try {
        $admin->ret("ALTER TABLE feedback ADD COLUMN f_rating INT(1) DEFAULT 5 AFTER f_message");
    } catch(Exception $e) {
        // Column probably already exists, ignore error
    }
    
    $query = "INSERT INTO feedback (u_id, f_message, f_rating) VALUES ('$u_id', '$message', '$rating')";
    $admin->cud($query, "Thank you for your feedback!");
    
    $admin->redirect("../index");
}
?>
