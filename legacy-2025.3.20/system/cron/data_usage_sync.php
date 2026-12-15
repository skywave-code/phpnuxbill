<?php
/**
 * PHPNuxBill 2025.3.20 legacy-compatible Data Usage cron runner.
 * Run from CLI every 5 minutes. Do not place this file in system/plugin/.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}
$lockFp = @fopen(sys_get_temp_dir() . '/data_usage_cron.lock', 'c');
if ($lockFp && !flock($lockFp, LOCK_EX | LOCK_NB)) {
    exit(0);
}
$rootPath = realpath(__DIR__ . '/../..');
if (!$rootPath || !is_file($rootPath . '/init.php')) {
    fwrite(STDERR, "Could not locate PHPNuxBill init.php\n");
    exit(1);
}
chdir($rootPath);
require_once $rootPath . '/init.php';
if (function_exists('data_usage_sync')) {
    data_usage_sync();
}
if ($lockFp) {
    flock($lockFp, LOCK_UN);
    fclose($lockFp);
}
