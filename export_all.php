<?php
require_once 'db.php';
header('Content-Type: text/plain');

$tables = ['users', 'products', 'orders', 'chat_history'];
$outputDir = 'database';

if (!is_dir($outputDir)) mkdir($outputDir, 0777, true);

foreach ($tables as $table) {
    if($table === 'orders') {
        // We actually want orders AND order_items if separate, but currently items are JSON in 'orders'
        // So just 'orders' is fine.
    }
    
    $filename = "$outputDir/{$table}_data.sql";
    $content = "-- NSP Gadgets $table Data Dump\n";
    $content .= "-- Generated on " . date('Y-m-d H:i:s') . "\n\n";
    
    // Get columns
    $cols = [];
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table`");
    if(!$res) continue; // Table might not exist
    while($row = mysqli_fetch_assoc($res)) {
        $cols[] = $row['Field'];
    }
    
    $content .= "INSERT INTO `$table` (`" . implode("`, `", $cols) . "`) VALUES\n";
    
    $rows = [];
    $dataRes = mysqli_query($conn, "SELECT * FROM `$table`");
    while($row = mysqli_fetch_assoc($dataRes)) {
        $vals = [];
        foreach($cols as $col) {
            $val = $row[$col];
            if($val === null) $vals[] = "NULL";
            else $vals[] = "'" . mysqli_real_escape_string($conn, $val) . "'";
        }
        $rows[] = "(" . implode(", ", $vals) . ")";
    }
    
    if(!empty($rows)) {
        $content .= implode(",\n", $rows) . ";\n";
        file_put_contents($filename, $content);
        echo "Exported $table to $filename\n";
    } else {
        echo "No data in $table\n";
    }
}
echo "Done.";
?>
