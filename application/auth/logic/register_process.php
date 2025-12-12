<?php
session_start();
require_once '../../../database/connect.php';

// Получение данных из формы регистрации, чтобы проверить их на валидность, а после сохранить в бд если они корректны
if (isset($_POST['register'])) {
    $name = trim($_POST['name']);               // trim убирает пробелы в начале и конце строки
    $nickname = trim($_POST['nickname']);       // то есть если " example@gmail.com " = "example@gmail.com"
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    // массив для ошибок валидации тута будет храниться все ошибки, чтоб потом их сохранить этот массив с помощью session, ведь у http память как у рыбки 
    $errors = [];
    
    // ПРОВЕРКА ДАННЫХ
    // имя состоит минимум из 4 символов
    if (empty($name) || strlen($name) < 4) {
        $errors[] = "Имя должно содержать минимум 4 символа";
    }
    // логин состоит минимум из 4 символов
    if (empty($nickname) || strlen($nickname) < 4) {
        $errors[] = "Логин должен содержать минимум 4 символа";
    }
    // емаил должен быть похож на настоящий емаил
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный email";
    }
    // пароль состоит минимум из 4 символов
    if (empty($password) || strlen($password) < 4) {
        $errors[] = "Пароль должен содержать минимум 4 символа";
    }
    // Равны ли данные из этих двух полей (password и password_confirm)
    if ($password !== $password_confirm) {
        $errors[] = "Пароли не совпадают";
    }
    // есть ли уже существующие записи в бд с такими же nickname и email
    if (empty($errors)) {
        // есть ли уже существующие записи в бд с таким логином
        $dbh = $conn->prepare
        ("SELECT id FROM users WHERE nickname = :nickname");
        
        $dbh->execute(['nickname' => $nickname]);
        
        if ($dbh->rowCount() > 0) {
            $errors[] = "Пользователь с таким логином уже существует";
        }
        
        // есть ли уже существующие записи в бд с таким email
        $dbh = $conn->prepare
        ("SELECT id FROM users WHERE email = :email");
        
        $dbh->execute(['email' => $email]);
        
        if ($dbh->rowCount() > 0) {
            $errors[] = "Пользователь с такой почтой уже существует";
        }
    }
    
    // Если есть ошибки, сохраняем их в сессию и производим редирект на страницу регистрации
    if (!empty($errors)) {
        $error_message = '';
        foreach ($errors as $error) {
            $error_message .= "• " . $error . "<br>";
        }
        $_SESSION['error'] = $error_message;
        header('Location: ../register.php');
        exit();
    }
    
    // Хеширование пароля
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    // Добавление пользователя в БД
    $dbh = $conn->prepare
    ("INSERT INTO users (name, nickname, email, password, role) 
      VALUES (:name, :nickname, :email, :password, 'user')");
    
    $dbh->execute([
        'name' => $name,
        'nickname' => $nickname,
        'email' => $email,
        'password' => $hashed_password
    ]);
    
    if ($dbh->rowCount() > 0) {
        $_SESSION['success'] = "Регистрация успешна! Войдите в систему";
        header('Location: ../login.php');
        exit();
    } else {
        $_SESSION['error'] = "Ошибка регистрации";
        header('Location: ../register.php');
        exit();
    }
}
?>