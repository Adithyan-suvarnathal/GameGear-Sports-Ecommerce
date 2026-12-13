<?php
include "../../config.php";
$admin = new Admin();

// Add Category
if (isset($_POST['add_category'])) {
    $name = $_POST['name'];
    $image = $_FILES['image']['name'];
    $target = "../../assets/images/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $query = "INSERT INTO categories (c_name, c_image) VALUES ('$name', '$image')";
        $admin->cud($query, "Category Added Successfully!");
    } else {
        echo "<script>alert('Image upload failed!');</script>";
    }
    $admin->redirect("../manage_category");
}

// Delete Category
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM categories WHERE c_id = '$id'";
    $admin->cud($query, "Category Deleted Successfully!");
    $admin->redirect("../manage_category");
}

// Update Category
if (isset($_POST['update_category'])) {
    $id = $_POST['c_id'];
    $name = $_POST['name'];
    
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../../assets/images/" . basename($image);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $query = "UPDATE categories SET c_name = '$name', c_image = '$image' WHERE c_id = '$id'";
        } else {
            $query = "UPDATE categories SET c_name = '$name' WHERE c_id = '$id'";
        }
    } else {
        $query = "UPDATE categories SET c_name = '$name' WHERE c_id = '$id'";
    }
    
    $admin->cud($query, "Category Updated Successfully!");
    $admin->redirect("../manage_category");
}
?>
