<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

if (function_exists('verifyCsrfToken') && !verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Invalid security token. Please refresh and try again.']);
    exit;
}

if (!empty($_POST['website_hp'] ?? '')) {
    echo json_encode(['ok' => true, 'message' => 'Thank you for your feedback!']);
    exit;
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$type = (string)($_POST['type'] ?? 'suggestion');
$rating = (int)($_POST['rating'] ?? 5);
$message = trim((string)($_POST['message'] ?? ''));

$allowedTypes = ['feedback', 'suggestion', 'feature_request', 'bug_report'];
if (!in_array($type, $allowedTypes, true)) {
    $type = 'suggestion';
}
if ($rating < 1 || $rating > 5) {
    $rating = 5;
}
if (mb_strlen($name) < 2 || mb_strlen($message) < 10) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter your name and at least 10 characters of feedback.']);
    exit;
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid email address.']);
    exit;
}

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS feedbacks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) DEFAULT NULL,
            type VARCHAR(32) NOT NULL DEFAULT 'suggestion',
            rating TINYINT NOT NULL DEFAULT 5,
            message TEXT NOT NULL,
            status VARCHAR(24) NOT NULL DEFAULT 'new',
            admin_note TEXT DEFAULT NULL,
            ip_hash VARCHAR(64) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_status_created (status, created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    $ipHash = $ip !== '' ? hash('sha256', $ip) : null;

    $stmt = $pdo->prepare(
        "INSERT INTO feedbacks (name, email, type, rating, message, ip_hash)
         VALUES (:name, :email, :type, :rating, :message, :ip_hash)"
    );
    $stmt->execute([
        ':name' => mb_substr($name, 0, 120),
        ':email' => $email !== '' ? mb_substr($email, 0, 160) : null,
        ':type' => $type,
        ':rating' => $rating,
        ':message' => mb_substr($message, 0, 3000),
        ':ip_hash' => $ipHash,
    ]);

    echo json_encode([
        'ok' => true,
        'message' => 'Shukriya! Aapka feedback/suggestion save ho gaya hai — humare next updates mein ispar kaam hoga.'
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save feedback right now. Please try again later.']);
}
