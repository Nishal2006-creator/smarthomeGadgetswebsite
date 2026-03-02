<?php
require_once 'db.php';
header('Content-Type: text/plain');

$tables = ['users', 'products', 'orders', 'chat_history'];
$outputDir = 'database';

if (!is_dir($outputDir)) mkdir($outputDir, 0777, true);

foreach ($tables as $table) {
    echo "Processing $table...\n";
    $filename = "$outputDir/{$table}_data.sql";
    
    // Check if table exists
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if(mysqli_num_rows($check) == 0) {
        echo "Table $table does not exist!\n";
        continue;
    }

    $countRes = mysqli_query($conn, "SELECT COUNT(*) as c FROM `$table`");
    $countRow = mysqli_fetch_assoc($countRes);
    echo "Rows in $table: " . $countRow['c'] . "\n";
    
    if($countRow['c'] == 0) {
        continue;
    }

    $content = "-- NSP Gadgets $table Data Dump\n";
    $content .= "-- Generated on " . date('Y-m-d H:i:s') . "\n\n";
    
    // Get columns
    $cols = [];
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table`");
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
    }
}
echo "Done.";
?>
