<?php
require_once 'db.php';

// Fix Orders Table
$res = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'user_id'");
if(mysqli_num_rows($res) == 0) {
    echo "Adding user_id to orders table...<br>";
    mysqli_query($conn, "ALTER TABLE orders ADD COLUMN user_id INT NULL AFTER id");
    mysqli_query($conn, "ALTER TABLE orders ADD INDEX idx_user_id (user_id)");
} else {
    echo "user_id already exists in orders.<br>";
}

// Fix Chat History Table (just in case)
$res = mysqli_query($conn, "SHOW TABLES LIKE 'chat_history'");
if(mysqli_num_rows($res) == 0) {
    echo "Creating chat_history table...<br>";
    mysqli_query($conn, "CREATE TABLE `chat_history` (
      `id` INT(11) NOT NULL AUTO_INCREMENT,
      `user_id` VARCHAR(100) NOT NULL DEFAULT 'guest',
      `user_message` TEXT NOT NULL,
      `bot_response` TEXT NOT NULL,
      `mode` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
      `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      INDEX `idx_user_id` (`user_id`),
      INDEX `idx_created_at` (`created_at`)
    )");
} else {
    echo "chat_history table exists.<br>";
}

echo "Schema fixed.";
?>
