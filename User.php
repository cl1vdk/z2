<?php
class User {
    private $pdo;
    private $userId;

    public function __construct($userId = null) {
        $this->pdo = Database::getInstance();
        $this->userId = $userId ?: ($_SESSION['user_id'] ?? null);
    }

    public function updateContacts($phone, $email) {
        $stmt = $this->pdo->prepare("UPDATE users SET phone = ?, email = ? WHERE id = ?");
        return $stmt->execute([$phone, $email, $this->userId]);
    }

    public function changePassword($oldPassword, $newPassword) {
        $stmt = $this->pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$this->userId]);
        $user = $stmt->fetch();

        if (password_verify($oldPassword, $user['password_hash'])) {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            return $stmt->execute([$newHash, $this->userId]);
        }
        return false;
    }

    public function getUnreadNotifications() {
        if (!$this->userId) return [];
        $stmt = $this->pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC");
        $stmt->execute([$this->userId]);
        return $stmt->fetchAll();
    }
}
?>