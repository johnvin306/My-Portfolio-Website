<?php
require_once 'config.php';

if (isset($_POST['submit'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        header("Location: index.php?error=emptyfields");
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?error=invalidemail");
        exit();
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        
        header("Location: index.php?success=messagesent");
        exit();
    } catch(PDOException $e) {
        header("Location: index.php?error=dberror");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>