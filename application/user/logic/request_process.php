<?php
require_once '../../auth/logic/check_auth.php';
require_once '../../../database/connect.php';

GoLogin(); // Проверка авторизации

if (isset($_POST['create_request'])) {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    // Валидация
    $errors = [];
    
    // Проверка названия
    if (empty($title) || strlen($title) < 5) {
        $errors[] = "Название должно содержать минимум 5 символов";
    }
    
    // Проверка описания
    if (empty($description) || strlen($description) < 10) {
        $errors[] = "Описание должно содержать минимум 10 символов";
    }
    
    // Если есть ошибки
    if (!empty($errors)) {
        $error_message = '';
        foreach ($errors as $error) {
            $error_message .= "• " . $error . "<br>";
        }
        $_SESSION['error'] = $error_message;
        header('Location: ../create_request.php');
        exit();
    }
    
    // Добавление заявки в БД
    $dbh = $conn->prepare("INSERT INTO requests (user_id, title, description, status) VALUES (:user_id, :title, :description, 'pending')");
    
    $dbh->execute([
        'user_id' => $user_id,
        'title' => $title,
        'description' => $description
    ]);
    
    if ($dbh->rowCount() > 0) {
        $_SESSION['success'] = "Заявка успешно создана! Наш специалист свяжется с вами в ближайшее время.";
        header('Location: ../my_requests.php');
        exit();
    } else {
        $_SESSION['error'] = "Ошибка при создании заявки";
        header('Location: ../create_request.php');
        exit();
    }
}
?>