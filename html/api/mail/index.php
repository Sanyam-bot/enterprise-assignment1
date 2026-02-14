<?php
require '../../vendor/autoload.php';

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

// GET - Get all mails
if ($method === 'GET') {
    $page->list($mail->getAllMail());
    exit;
}

// POST - Create new mail
if ($method === 'POST') {
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    if (isset($data['subject']) && isset($data['body'])) {
        $id = $mail->createMail($data['subject'], $data['body']);
        $page->item(['id' => $id]);
    } else {
        $page->badRequest();
    }
    exit;
}

$page->badRequest();