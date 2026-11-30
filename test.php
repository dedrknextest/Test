<?php
echo "ID: " . posix_getuid() . "\n";
echo "USER: " . posix_getpwuid(posix_getuid())['name'] . "\n";
echo "HOST: " . gethostname() . "\n";
echo "PWD: " . getcwd() . "\n";
echo "PHP: " . PHP_VERSION . "\n";
echo "\n=== ENV ===\n";
foreach (getenv() as $k => $v) echo "$k=$v\n";
echo "\n=== FILES ===\n";
foreach (scandir('.') as $f) echo "$f\n";
?>   
