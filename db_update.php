<?php
include "config.php";
$admin = new Admin();
try {
    $admin->ret("ALTER TABLE feedback ADD COLUMN f_rating INT(1) DEFAULT 5 AFTER f_message");
    echo "Column added successfully";
} catch(Exception $e) {
    echo "Error or column already exists: " . $e->getMessage();
}
?>
