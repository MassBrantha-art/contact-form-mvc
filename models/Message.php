<?php
require_once __DIR__ . '/../config/db.php';

class Message {
    public static function save($name, $email, $message) {
        $conn = Database::connect();
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
}
?>
