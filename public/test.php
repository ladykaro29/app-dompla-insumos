<?php
echo "PHP is working!\n";
echo "Current path: " . __DIR__ . "\n";
echo "Base path: " . dirname(__DIR__) . "\n";

// Check .env
$env_file = dirname(__DIR__) . '/.env';
if (file_exists($env_file)) {
    echo "✓ .env file EXISTS\n";
} else {
    echo "✗ .env file MISSING (this is the problem!)\n";
}

// Check config files
$config_dir = dirname(__DIR__) . '/config';
if (is_dir($config_dir)) {
    echo "✓ config/ directory exists\n";
    $files = scandir($config_dir);
    foreach ($files as $f) {
        if ($f !== '.' && $f !== '..') {
            echo "  - $f\n";
        }
    }
} else {
    echo "✗ config/ directory missing\n";
}
?>
