<?php
require_once __DIR__ . '/../models/Message.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    Message::save($name, $email, $message);
    header("Location: /contact-form-mvc/public/index.php?success=1");
}
?>
