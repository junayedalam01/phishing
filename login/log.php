<?php
function logRequest(): void
{
    $logData = [
        'time'       => date('Y-m-d H:i:s'),
        'ip'         => $_SERVER['REMOTE_ADDR'] ?? '',
        'method'     => $_SERVER['REQUEST_METHOD'] ?? '',
        'uri'        => $_SERVER['REQUEST_URI'] ?? '',
        'status'     => http_response_code(),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
        'referer'    => $_SERVER['HTTP_REFERER'] ?? '',
    ];

    $logFile = __DIR__ . '/logs/request.log';
    // Ensure the directory exists and is writable
    if (!is_dir(dirname($logFile))) {
        mkdir(dirname($logFile), 0755, true);
    }

    file_put_contents(
        $logFile,
        json_encode($logData, JSON_UNESCAPED_UNICODE) . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );
}

// Call before script execution ends or after response is sent
logRequest();