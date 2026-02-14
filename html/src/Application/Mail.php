<?php
namespace Application;

use finfo;
use PDO;

class Mail {
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function createMail($subject, $body) {
        $stmt = $this->pdo->prepare("INSERT INTO mail (subject, body) VALUES (?, ?) RETURNING id");
        $stmt->execute([$subject, $body]);

        return $stmt->fetchColumn();
    }

    public function getMail($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM mail WHERE id=?");
        $stmt->execute(params: [$id]);

        return $stmt->fetch();        
    }

    public function getAllMail() {
        $stmt = $this->pdo->query("SELECT * FROM mail");
        return $stmt->fetchAll();
    }

    public function updateMail($id, $subject, $body) {
        $stmt = $this->pdo->prepare("UPDATE mail SET subject=?, body=? WHERE id=? RETURNING *");
        $stmt->execute([$subject, $body, $id]);

        return $stmt->fetch();
    }

    public function deleteMail ($id) {
        $stmt = $this->pdo->prepare("DELETE FROM mail WHERE id=?");
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}