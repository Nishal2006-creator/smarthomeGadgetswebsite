<?php
$url = 'http://localhost/NSP_Gadgets/api/chatbot_debug.php';
$data = ['message' => 'Show Smart Bed', 'mode' => 'user'];

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    ],
];
$context  = stream_context_create($options);
echo file_get_contents($url, false, $context);
?>
