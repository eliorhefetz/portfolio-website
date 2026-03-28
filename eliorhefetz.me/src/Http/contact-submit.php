<?php
declare(strict_types=1);

require_once __DIR__ . '/../Support/csrf.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
$dotenv->safeLoad();

header('Content-Type: application/json; charset=UTF-8');

function jsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function getClientIp(): string
{
    $candidates = [
        $_SERVER['HTTP_CF_CONNECTING_IP'] ?? null,
        $_SERVER['HTTP_X_FORWARDED_FOR'] ?? null,
        $_SERVER['REMOTE_ADDR'] ?? null,
    ];

    foreach ($candidates as $candidate) {
        if (!is_string($candidate) || $candidate === '') {
            continue;
        }

        if (strpos($candidate, ',') !== false) {
            $parts = array_map('trim', explode(',', $candidate));
            $candidate = $parts[0] ?? '';
        }

        if ($candidate !== '' && filter_var($candidate, FILTER_VALIDATE_IP)) {
            return $candidate;
        }
    }

    return 'unknown';
}

function writeContactLog(string $level, string $message, array $context = []): void
{
    $logDir = dirname(__DIR__, 2) . '/storage/logs';
    $logFile = $logDir . '/contact.log';

    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }

    $payload = [
        'time' => gmdate('Y-m-d H:i:s'),
        'level' => strtoupper($level),
        'message' => $message,
        'context' => $context,
    ];

    $line = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;

    @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
}

function failAndLog(int $statusCode, string $message, string $logMessage, array $context = [], array $extra = []): void
{
    writeContactLog('error', $logMessage, $context);

    jsonResponse($statusCode, array_merge([
        'success' => false,
        'message' => $message,
    ], $extra));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    failAndLog(405, 'Method not allowed.', 'Invalid request method.', [
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'unknown',
        'ip' => getClientIp(),
    ]);
}

$ip = getClientIp();
$now = time();

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    failAndLog(403, 'Security validation failed.', 'CSRF validation failed.', [
        'ip' => $ip,
    ]);
}

if (!empty($_POST['company'] ?? '')) {
    failAndLog(400, 'Invalid submission.', 'Honeypot field was filled.', [
        'ip' => $ip,
    ]);
}

$formStart = (int)($_POST['form_start'] ?? 0);

if ($formStart > 0 && ($now - $formStart) < 3) {
    failAndLog(400, 'Submission too fast.', 'Form submitted too quickly.', [
        'ip' => $ip,
        'elapsed_seconds' => $now - $formStart,
    ]);
}

$sessionCooldownSeconds = 30;

if (
    !empty($_SESSION['contact_last_submit']) &&
    ($now - (int)$_SESSION['contact_last_submit']) < $sessionCooldownSeconds
) {
    failAndLog(429, 'Please wait before sending another message.', 'Session cooldown triggered.', [
        'ip' => $ip,
        'cooldown_seconds' => $sessionCooldownSeconds,
    ]);
}

$ipRateLimitWindowSeconds = 600;
$ipRateLimitMaxAttempts = 3;

if (!isset($_SESSION['contact_ip_rate_limit']) || !is_array($_SESSION['contact_ip_rate_limit'])) {
    $_SESSION['contact_ip_rate_limit'] = [];
}

$ipAttempts = $_SESSION['contact_ip_rate_limit'][$ip] ?? [];
$ipAttempts = array_values(array_filter($ipAttempts, static fn ($timestamp): bool => is_int($timestamp) && ($now - $timestamp) < $ipRateLimitWindowSeconds));

if (count($ipAttempts) >= $ipRateLimitMaxAttempts) {
    failAndLog(429, 'Too many requests from your network. Please try again later.', 'IP rate limit triggered.', [
        'ip' => $ip,
        'window_seconds' => $ipRateLimitWindowSeconds,
        'max_attempts' => $ipRateLimitMaxAttempts,
    ]);
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$errors = [];

if ($name === '') {
    $errors[] = 'Name is required.';
} elseif (mb_strlen($name) < 2) {
    $errors[] = 'Name must be at least 2 characters.';
} elseif (mb_strlen($name) > 25) {
    $errors[] = 'Name must be at most 25 characters.';
} elseif (!preg_match("/^[A-Za-z]+(?:[ '-][A-Za-z]+)*$/", $name)) {
    $errors[] = 'Name must contain English letters only.';
}

if ($email === '') {
    $errors[] = 'Email is required.';
} elseif (mb_strlen($email) > 40) {
    $errors[] = 'Email must be at most 40 characters.';
} elseif (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    preg_match('/[^\x20-\x7E]/', $email) ||
    preg_match('/[\r\n]/', $email) ||
    !preg_match('/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/', $email)
) {
    $errors[] = 'Enter a valid email address.';
}

if ($message === '') {
    $errors[] = 'Message is required.';
} elseif (mb_strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters.';
} elseif (mb_strlen($message) > 1500) {
    $errors[] = 'Message must be at most 1500 characters.';
} elseif (!preg_match('/^[A-Za-z0-9\s.,!?()\'"@#:\-\/\r\n]+$/', $message)) {
    $errors[] = 'Message must contain English characters only.';
}

$domain = substr(strrchr($email, '@') ?: '', 1);

if ($email !== '') {
    if (
        $domain === '' ||
        strpos($domain, '.') === false ||
        !preg_match('/\.[A-Za-z]{2,}$/', $domain)
    ) {
        $errors[] = 'Email domain is invalid.';
    } elseif (!checkdnsrr($domain, 'MX') && !checkdnsrr($domain, 'A')) {
        $errors[] = 'Email domain does not appear to accept mail.';
    }
}

if ($errors !== []) {
    failAndLog(422, $errors[0], 'Contact form validation failed.', [
        'ip' => $ip,
        'errors' => $errors,
        'email' => $email,
    ], [
        'errors' => $errors,
    ]);
}

$mailHost = $_ENV['MAIL_HOST'] ?? getenv('MAIL_HOST') ?: '';
$mailPort = (int)($_ENV['MAIL_PORT'] ?? getenv('MAIL_PORT') ?: 465);
$mailUsername = $_ENV['MAIL_USERNAME'] ?? getenv('MAIL_USERNAME') ?: '';
$mailPassword = $_ENV['MAIL_PASSWORD'] ?? getenv('MAIL_PASSWORD') ?: '';
$mailFrom = $_ENV['MAIL_FROM'] ?? getenv('MAIL_FROM') ?: '';
$mailFromName = $_ENV['MAIL_FROM_NAME'] ?? getenv('MAIL_FROM_NAME') ?: 'Website Contact Form';
$mailTo = $_ENV['MAIL_TO'] ?? getenv('MAIL_TO') ?: '';
$mailEncryption = strtolower((string)($_ENV['MAIL_ENCRYPTION'] ?? getenv('MAIL_ENCRYPTION') ?: 'ssl'));

if (
    $mailHost === '' ||
    $mailUsername === '' ||
    $mailPassword === '' ||
    $mailFrom === '' ||
    $mailTo === ''
) {
    failAndLog(500, 'Mail service is not configured.', 'Mail configuration is incomplete.', [
        'ip' => $ip,
    ]);
}

$escapedName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$escapedEmail = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$escapedMessage = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = $mailHost;
    $mail->SMTPAuth = true;
    $mail->Username = $mailUsername;
    $mail->Password = $mailPassword;
    $mail->Port = $mailPort;
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    if ($mailEncryption === 'tls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } elseif ($mailEncryption === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        $mail->SMTPSecure = false;
        $mail->SMTPAutoTLS = false;
    }

    $mail->setFrom($mailFrom, $mailFromName);
    $mail->addAddress($mailTo);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'New contact form submission - eliorhefetz.me';
    $mail->Body = "
        <html lang='en'>
        <head><meta charset='UTF-8'></head>
        <body style='font-family:Arial,Helvetica,sans-serif;line-height:1.6;color:#111;'>
            <h2>New contact form submission</h2>
            <p><strong>Name:</strong> {$escapedName}</p>
            <p><strong>Email:</strong> {$escapedEmail}</p>
            <p><strong>Message:</strong><br>{$escapedMessage}</p>
            <p><strong>IP:</strong> " . htmlspecialchars($ip, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>
        </body>
        </html>
    ";
    $mail->AltBody =
        "New contact form submission\n\n" .
        "Name: {$name}\n" .
        "Email: {$email}\n" .
        "IP: {$ip}\n\n" .
        "Message:\n{$message}\n";

    $mail->send();

    $ipAttempts[] = $now;
    $_SESSION['contact_ip_rate_limit'][$ip] = $ipAttempts;
    $_SESSION['contact_last_submit'] = $now;
    unset($_SESSION['csrf_token']);

    writeContactLog('info', 'Contact form submitted successfully.', [
        'ip' => $ip,
        'email' => $email,
    ]);

    jsonResponse(200, [
        'success' => true,
        'message' => 'Your message has been sent successfully.',
        'new_csrf_token' => csrf_token(),
    ]);
} catch (Exception $exception) {
    failAndLog(500, 'Failed to send message. Please try again later.', 'PHPMailer send failed.', [
        'ip' => $ip,
        'email' => $email,
        'error_info' => $mail->ErrorInfo,
        'exception' => $exception->getMessage(),
    ]);
}