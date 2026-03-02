<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    // create a dummy user if not logged in
    $email = 'test@example.com';
    $password = password_hash('password', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT IGNORE INTO users (fullname, email, password, role) VALUES ('Test User', ?, ?, 'user')");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    
    $uid = $stmt->insert_id;
    if (!$uid) {
        $res = $conn->query("SELECT id FROM users WHERE email = '$email'");
        $uid = $res->fetch_assoc()['id'];
    }
    $_SESSION['user_id'] = $uid;
    $_SESSION['email'] = $email;
    $_SESSION['fullname'] = 'Test User';
    echo "Logged in as Test User (ID: $uid)<br>";
}

$user_id = $_SESSION['user_id'];
$items = json_encode([
    ['name' => 'Smart Watch', 'price' => 5000, 'quantity' => 1, 'image' => 'https://via.placeholder.com/150'],
    ['name' => 'Wireless Buds', 'price' => 2000, 'quantity' => 2, 'image' => 'https://via.placeholder.com/150']
]);
$total = 9000;
$date = date('Y-m-d H:i:s');

$stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, customer_email, items, total, status, created_at) VALUES (?, 'Test User', 'test@example.com', ?, ?, 'pending', ?)");
$stmt->bind_param("issds", $user_id, $items, $total, $date);

if ($stmt->execute()) {
    echo "Test order created successfully! Order ID: " . $stmt->insert_id;
} else {
    echo "Error creating order: " . $stmt->error;
}
?>
