<?php
include "../../config.php";
$admin = new Admin();

// Add Product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    $image = $_FILES['image']['name'];
    $target = "../../assets/images/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $query = "INSERT INTO products (p_name, c_id, p_price, p_stock, p_description, p_image) 
                  VALUES ('$name', '$category', '$price', '$stock', '$description', '$image')";
        $admin->cud($query, "Product Added Successfully!");
    } else {
        echo "<script>alert('Image upload failed!');</script>";
    }
    $admin->redirect("../manage_products");
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM products WHERE p_id = '$id'";
    $admin->cud($query, "Product Deleted Successfully!");
    $admin->redirect("../manage_products");
}

// Update Product
if (isset($_POST['update_product'])) {
    $id = $_POST['p_id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../../assets/images/" . basename($image);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $query = "UPDATE products SET p_name = '$name', c_id = '$category', p_price = '$price', p_stock = '$stock', p_description = '$description', p_image = '$image' WHERE p_id = '$id'";
        } else {
            $query = "UPDATE products SET p_name = '$name', c_id = '$category', p_price = '$price', p_stock = '$stock', p_description = '$description' WHERE p_id = '$id'";
        }
    } else {
        $query = "UPDATE products SET p_name = '$name', c_id = '$category', p_price = '$price', p_stock = '$stock', p_description = '$description' WHERE p_id = '$id'";
    }
    
    $admin->cud($query, "Product Updated Successfully!");
    $admin->redirect("../manage_products");
}
?>
