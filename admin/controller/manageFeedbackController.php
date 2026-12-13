<?php
include "../../config.php";
$admin = new Admin();

// Delete Feedback
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM feedback WHERE f_id = '$id'";
    $admin->cud($query, "Feedback deleted successfully!");
    $admin->redirect("../view_feedback");
}
?>
