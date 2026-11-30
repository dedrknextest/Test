<?php
echo "=== GIT REMOTE ===\n";
echo shell_exec('git remote -v 2>/dev/null') . "\n";
echo "\n=== GIT LOG ===\n";
echo shell_exec('git log --oneline -5 2>/dev/null') . "\n";
echo "\n=== CONTAINER CHECK ===\n";
echo "cgroup: " . file_get_contents('/proc/1/cgroup') . "\n";
echo "\n=== CAPABILITIES ===\n";
echo shell_exec('grep Cap /proc/self/status 2>/dev/null') . "\n";
echo "\n=== HOME DIR ===\n";
echo shell_exec('ls -la /home/linear/ 2>/dev/null') . "\n";
echo "\n=== ROOT FS ===\n";
echo shell_exec('ls / 2>/dev/null') . "\n";
echo "\n=== MOUNTS ===\n";
echo shell_exec('cat /proc/mounts 2>/dev/null | head -15') . "\n";
?>   
