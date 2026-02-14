<?php
require '../../../vendor/autoload.php';

use Application\Mail;
use Application\Page;

$dsn = "pgsql:host=" . getenv('DB_PROD_HOST') . ";dbname=" . getenv('DB_PROD_NAME');
try {
    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo "Database connection failed: " . $e->getMessage();
    exit;
}

$mail = new Mail($pdo);
$page = new Page();

$method = $_SERVER['REQUEST_METHOD'];

// Extract ID from URL path (e.g., /api/mail/1)
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($uri, '/'));
$id = end($parts);

// GET - Get specific mail by ID
if ($method === 'GET') {
    $result = $mail->getMail($id);
    if ($result) {
        $page->item($result);
    } else {
        $page->notFound();
    }
    exit;
}

// PUT - Update existing mail
if ($method === 'PUT') {
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    if (isset($data['subject']) && isset($data['body'])) {
        $result = $mail->updateMail($id, $data['subject'], $data['body']);
        if ($result) {
            $page->item($result);
        } else {
            $page->notFound();
        }
    } else {
        $page->badRequest();
    }
    exit;
}

// DELETE - Delete mail by ID
if ($method === 'DELETE') {
    $result = $mail->deleteMail($id);
    if ($result) {
        $page->item(['deleted' => true]);
    } else {
        $page->notFound();
    }
    exit;
}

$page->badRequest();
