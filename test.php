<?php
$output = shell_exec('id -u');
echo "User ID: " . trim($output);
?>   
