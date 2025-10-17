<?php
$path = __DIR__ . DIRECTORY_SEPARATOR . 'bootstrap' . DIRECTORY_SEPARATOR . 'cache';
echo "Path: ";
$rp = realpath($path);
var_export($rp);
echo PHP_EOL;
echo "is_writable: ";
var_export(is_writable($path));
echo PHP_EOL;
$testFile = $path . DIRECTORY_SEPARATOR . 'test_write.txt';
$res = @file_put_contents($testFile, "x");
if ($res === false) {
    echo "write_result: failed" . PHP_EOL;
    $err = error_get_last();
    if ($err) {
        echo "error: " . $err['message'] . PHP_EOL;
    }
} else {
    echo "write_result: wrote $res bytes" . PHP_EOL;
    unlink($testFile);
}
echo "whoami: " . trim(shell_exec('whoami')) . PHP_EOL;
echo "php_uid: " . (function_exists('posix_geteuid') ? posix_geteuid() : 'n/a') . PHP_EOL;
