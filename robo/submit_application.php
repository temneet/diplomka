<?php
require_once 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_name = trim($_POST['student_name']);
    $parent_phone = trim($_POST['parent_phone']);
    $student_age = intval($_POST['student_age']);
    $experience = $_POST['experience'] ?? 'no';
    $message = trim($_POST['message'] ?? '');
    
    // Валидация
    if(empty($student_name) || empty($parent_phone) || empty($student_age)) {
        header('Location: index.php?error=1#apply');
        exit;
    }
    
    if($student_age < 7 || $student_age > 17) {
        header('Location: index.php?error=1#apply');
        exit;
    }
    
    // Сохранение заявки
    $stmt = $pdo->prepare("INSERT INTO applications (student_name, parent_phone, student_age, experience, message) VALUES (?, ?, ?, ?, ?)");
    
    if($stmt->execute([$student_name, $parent_phone, $student_age, $experience, $message])) {
        header('Location: index.php?success=1#apply');
    } else {
        header('Location: index.php?error=1#apply');
    }
} else {
    header('Location: index.php');
}
exit;
?>