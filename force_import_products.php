<?php
include 'db.php';
mysqli_report(MYSQLI_REPORT_OFF);

$files = ['database/users_data.sql', 'database/products_data.sql'];

foreach($files as $file) {
    if(!file_exists($file)) {
        echo "File not found: $file<br>";
        continue;
    }
    
    echo "Importing $file...<br>";
    $sql = file_get_contents($file);
    
    if(mysqli_multi_query($conn, $sql)) {
        echo "Query sent...<br>";
        do {
            if ($result = mysqli_store_result($conn)) {
                mysqli_free_result($result);
            }
        } while (mysqli_more_results($conn) && mysqli_next_result($conn));
        echo "Success.<br>";
    } else {
        echo "Error: " . mysqli_error($conn) . "<br>";
    }
}

// Check count again
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM products");
$row = mysqli_fetch_assoc($res);
echo "Product Count: " . $row['c'];
?>
