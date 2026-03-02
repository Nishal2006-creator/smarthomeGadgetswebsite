<?php
require_once 'db.php';

header('Content-Type: text/plain');

$tableName = 'products';
$filename = 'database/products_data.sql';

// Check if directory exists
if (!is_dir('database')) {
    mkdir('database', 0777, true);
}

$sql = "SELECT * FROM $tableName";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching data: " . mysqli_error($conn));
}

$content = "-- NSP Gadgets Product Data Dump\n";
$content .= "-- Generated on " . date('Y-m-d H:i:s') . "\n\n";
$content .= "INSERT INTO `$tableName` (`product_id`, `name`, `price`, `original_price`, `image_url`, `description`, `room_category`, `rating`, `reviews`) VALUES\n";

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $values = array_map(function($value) use ($conn) {
        if ($value === null) return "NULL";
        return "'" . mysqli_real_escape_string($conn, $value) . "'";
    }, [
        $row['product_id'],
        $row['name'],
        $row['price'],
        $row['original_price'],
        $row['image_url'],
        $row['description'],
        $row['room_category'],
        $row['rating'],
        $row['reviews']
    ]);
    
    $rows[] = "(" . implode(", ", $values) . ")";
}

$content .= implode(",\n", $rows) . ";\n";

if (file_put_contents($filename, $content)) {
    echo "Successfully exported products to $filename";
} else {
    echo "Failed to write file";
}
?>
