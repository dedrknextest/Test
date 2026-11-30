<?php
// File I/O compatibility test
$dir = '/tmp/linear-php-runtime/';

echo "Writable: " . (is_writable($dir) ? "yes" : "no") . "\n";
echo "Readable: " . (is_readable($dir) ? "yes" : "no") . "\n";

// List contents
$files = scandir($dir);
echo "Contents: " . implode(', ', $files) . "\n";

// Try writing a test file
$test = $dir . 'write_test_' . getmypid() . '.txt';
file_put_contents($test, "ok");
echo "Write: " . (file_exists($test) ? "success" : "failed") . "\n";

// Read it back
if (file_exists($test)) {
    echo "Read back: " . file_get_contents($test) . "\n";
    unlink($test);
}
?>   
