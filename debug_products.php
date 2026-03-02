<?php
include 'db.php';
header('Content-Type: text/plain');

echo "DB: " . $db . "\n";

// List all products
$res = mysqli_query($conn, "SELECT id, name FROM products");
echo "Products in DB:\n";
while($row = mysqli_fetch_assoc($res)) {
    echo $row['id'] . ": " . $row['name'] . "\n";
}

// Test Search
$term = "%smart bed%";
echo "\nTesting search for '$term':\n";
$stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ?");
$stmt->bind_param("s", $term);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()) {
    echo "Found: " . $row['name'];
} else {
    echo "Not Found";
}
?>
