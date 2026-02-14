<?php
use PHPUnit\Framework\TestCase;
use Application\Mail;

class MailTest extends TestCase {
    protected PDO $pdo;

    protected function setUp(): void
    {
        $dsn = "pgsql:host=" . getenv('DB_TEST_HOST') . ";dbname=" . getenv('DB_TEST_NAME');
        $this->pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'));
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Clean and reinitialize the table
        $this->pdo->exec("DROP TABLE IF EXISTS mail;");
        $this->pdo->exec("
            CREATE TABLE mail (
                id SERIAL PRIMARY KEY,
                subject TEXT NOT NULL,
                body TEXT NOT NULL
            );
        ");
    }

    public function testCreateMail() {
        $mail = new Mail($this->pdo);
        $id = $mail->createMail("Alice", "Hello world");
        $this->assertIsInt($id);
        $this->assertEquals(1, $id);
    }

    public function testGetMail() {
        $mail = new Mail(pdo: $this->pdo);
        $subject = "Alice";
        $body = "Hello world";

        // Create an email
        $id = $mail->createMail($subject, $body);
        
        // Get email
        $result = $mail->getMail($id);

        // Test it
        $this->assertIsArray($result);
        $this->assertEquals($id, $result['id']);
        $this->assertEquals($subject, $result['subject']);
        $this->assertEquals($body, $result['body']);
    }

    public function testGetAllEmail() {
        $mail = new Mail(pdo: $this->pdo);
        $subject = "Alice";
        $body = "Hello world";

        // Create an email
        $id1 = $mail->createMail($subject, $body);
        $id2 = $mail->createMail("Bob", "Goodbye world");

        // Get all emails
        $result = $mail->getAllMail();

        // Test it
        $this->assertIsArray($result);
        $this->assertCount(2, $result);
    }

    public function testUpdateMail() {
        $mail = new Mail(pdo: $this->pdo);
        $subject = "Alice";
        $body = "Hello world";

        // Create an email
        $id = $mail->createMail($subject, $body);

        // Update the email
        $result = $mail->updateMail($id, "Bob", "Goodbye world");

        // Test it
        $this->assertIsArray($result);
        $this->assertEquals($id, $result['id']);
        $this->assertEquals("Bob", $result['subject']);
        $this->assertEquals("Goodbye world", $result['body']);
    }

    public function testDeleteMail() {
        $mail = new Mail(pdo: $this->pdo);
        $subject = "Alice";
        $body = "Hello world";

        // Create an email
        $id = $mail->createMail($subject, $body);

        // Delete the email
        $result = $mail->deleteMail($id);

        $this->assertIsBool($result);
        $this->assertTrue($result);
    }
}