<?php
/** Tests APP_DEBUG flag using a subprocess to isolate defined constants. */
$root = dirname(__DIR__, 2);
$envPath = $root . '/.env';
if (file_exists($envPath)) {
    fwrite(STDERR, "Refusing to overwrite an existing .env\n");
    exit(2);
}
$cases = [
    ['content' => '', 'expected' => 'off', 'case' => 'missing env is safe'],
    ['content' => "APP_DEBUG=true\n", 'expected' => 'on', 'case' => 'explicit true enables debugging'],
    ['content' => "APP_DEBUG=false\n", 'expected' => 'off', 'case' => 'explicit false disables debugging'],
    ['content' => "APP_DEBUG=garbage\n", 'expected' => 'off', 'case' => 'unrecognized value fails closed'],
];
try {
    foreach ($cases as $case) {
        if ($case['content'] === '') {
            @unlink($envPath);
        } else {
            file_put_contents($envPath, $case['content']);
        }
        $code = 'require ' . var_export($root . '/config/config.php', true)
            . '; echo APP_DEBUG ? "on" : "off";';
        $process = proc_open([PHP_BINARY, '-r', $code],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        if (!is_resource($process)) {
            throw new RuntimeException('Cannot start PHP subprocess');
        }
        $output = [stream_get_contents($pipes[1])];
        $errors = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $status = proc_close($process);
        if ($status !== 0) {
            fwrite(STDERR, $errors);
        }
        $actual = implode('', $output);
        $output = [];
        if ($status !== 0 || $actual !== $case['expected']) {
            throw new RuntimeException('FAIL: ' . $case['case'] . ' (' . $actual . ')');
        }
        echo 'PASS: ' . $case['case'] . "\n";
    }
    echo "ALL 4 CONFIG CHECKS PASSED\n";
} finally {
    @unlink($envPath);
}