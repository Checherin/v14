<?php
require_once '../auth/logic/check_auth.php';
require_once '../../database/connect.php';

GoLogin(); // Проверка авторизации

$is_login = isLogin();
$is_admin = isAdmin();
$user_id = $_SESSION['user_id'];

// Получаем данные пользователя из сессии
$user_name = $_SESSION['user_name'];
$user_nickname = $_SESSION['user_nickname'];
$user_email = $_SESSION['user_email'];

// Обработка создания заявки
if (isset($_POST['create_request'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    $errors = [];
    
    if (empty($title) || strlen($title) < 5) {
        $errors[] = "Название должно содержать минимум 5 символов";
    }
    
    if (empty($description) || strlen($description) < 10) {
        $errors[] = "Описание должно содержать минимум 10 символов";
    }
    
    if (!empty($errors)) {
        $error_message = '';
        foreach ($errors as $error) {
            $error_message .= "• " . $error . "<br>";
        }
        $_SESSION['error'] = $error_message;
    } else {
        $dbh = $conn->prepare("INSERT INTO requests (user_id, title, description, status) VALUES (:user_id, :title, :description, 'pending')");
        $dbh->execute([
            'user_id' => $user_id,
            'title' => $title,
            'description' => $description
        ]);
        
        if ($dbh->rowCount() > 0) {
            $_SESSION['success'] = "Заявка успешно создана!";
        } else {
            $_SESSION['error'] = "Ошибка при создании заявки";
        }
    }
    
    header('Location: profile.php#my_requests');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - DEKKO</title>
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        /* Стили для двухколоночного layout */
        .profile_top_section {
            display: flex;
            gap: 30px;
            margin-bottom: 50px;
            align-items: flex-start;
        }

        .profile_info_mini {
            flex: 0 0 300px;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 20px;
        }

        .profile_info_mini h3 {
            font-size: 22px;
            margin-bottom: 20px;
            color: #2c3e50;
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        .profile_data_mini {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .profile_data_mini p {
            font-size: 16px;
            color: #555;
            margin: 0;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 5px;
        }

        .profile_data_mini p b {
            color: #2c3e50;
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .create_request_block {
            flex: 1;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .create_request_block h3 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .create_request_block p {
            font-size: 15px;
            line-height: 1.7;
            color: #666;
            margin-bottom: 25px;
        }

        /* Адаптивность */
        @media (max-width: 900px) {
            .profile_top_section {
                flex-direction: column;
            }

            .profile_info_mini {
                flex: 1;
                width: 100%;
                position: static;
            }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="header_block">
        <h1 class="logo"><a href="../guest/index.php">DEKKO</a></h1>
        <nav class="nav_menu">
            <ul class="nav_spisok">
                <li class="nav_li"><a href="../guest/index.php" class="button_nav">Главная</a></li>
                <li class="nav_li"><a href="../guest/about.php" class="button_nav">О нас</a></li>
                <li class="nav_li"><a href="../guest/gallery.php" class="button_nav">Галерея</a></li>
                <li class="nav_li"><a href="../guest/services.php" class="button_nav">Услуги</a></li>
                <li class="nav_li"><a href="../guest/contacts.php" class="button_nav">Контакты</a></li>
                <li class="nav_li"><a href="profile.php" class="button_use">Личный кабинет</a></li>
                <li class="nav_li"><a href="../auth/logout.php" class="button_nav">Выход</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    <section class="profile_section">
        <div class="profile_container">
            <h2 class="profile_title">👤 Личный кабинет</h2>
            
            <!-- Верхний блок: слева инфо, справа форма -->
            <div class="profile_top_section">
                <!-- ЛЕВЫЙ БЛОК: Информация о пользователе -->
                <div class="profile_info_mini">
                    <h3>Ваши данные</h3>
                    <div class="profile_data_mini">
                        <p><b>Имя:</b><?php echo htmlspecialchars($user_name); ?></p>
                        <p><b>Логин:</b><?php echo htmlspecialchars($user_nickname); ?></p>
                        <p><b>Email:</b><?php echo htmlspecialchars($user_email); ?></p>
                    </div>
                </div>

                <!-- ПРАВЫЙ БЛОК: Форма создания заявки -->
                <div class="create_request_block">
                    <h3>📝 Создать заявку на мебель</h3>
                    <p>
                        Заполните форму ниже, чтобы заказать мебель. Укажите название проекта и подробно опишите, 
                        какую мебель вы хотите: тип, размеры, материалы, цвет и другие пожелания.
                    </p>

                    <form action="" method="POST" class="request_form">
                        <div class="form_group">
                            <label for="title">Название проекта:</label>
                            <input type="text" id="title" name="title" placeholder="Например: Кухонная мебель на заказ" required>
                        </div>
                        
                        <div class="form_group">
                            <label for="description">Описание проекта мебели:</label>
                            <textarea id="description" name="description" rows="6" placeholder="Опишите какую мебель вы хотите заказать: размеры, материалы, пожелания по дизайну" required></textarea>
                        </div>
                        
                        <button type="submit" name="create_request" class="form_submit_button">Отправить заявку</button>
                        
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- НИЖНИЙ БЛОК: Таблица заявок -->
    <section class="requests_section" id="my_requests" style="background-color: #f4f4f4; padding-top: 0;">
        <div class="requests_container">
            <?php
            // Вывод заявок пользователя
            $dbh = $conn->prepare("SELECT * FROM requests WHERE user_id = :user_id ORDER BY created_at DESC");
            $dbh->execute(['user_id' => $user_id]);

            if ($dbh->rowCount() > 0) {
                $applications = $dbh->fetchAll(PDO::FETCH_ASSOC);

                echo '<br>';
                echo '<h2 class="flex">Ваши заявки</h2>';
                echo '<div class="flex">';
                echo '<table>';
                echo '<thead>
                        <tr>
                            <th>ID</th>
                            <th>Название проекта</th>
                            <th>Описание</th>
                            <th>Дата создания</th>
                            <th>Статус</th>
                        </tr>
                      </thead>';
                
                foreach ($applications as $app) {
                    echo '<tr>';
                    echo '<td>' . htmlentities($app['id']) . '</td>';
                    echo '<td>' . htmlentities($app['title']) . '</td>';
                    echo '<td>' . htmlentities(mb_substr($app['description'], 0, 100)) . '...</td>';
                    echo '<td>' . date('d.m.Y H:i', strtotime($app['created_at'])) . '</td>';

                    // Покрасим статус
                    if ($app['status'] == 'pending') {
                        echo '<td style="background:rgba(238, 255, 0, 0.47)">На рассмотрении</td>';
                    } else if ($app['status'] == 'accepted') {
                        echo '<td style="background:rgba(78, 248, 89, 0.45)">Одобрено</td>';
                    } else if ($app['status'] == 'rejected') {
                        echo '<td style="background:rgba(252, 120, 120, 0.45)">Отклонено</td>';
                    } else {
                        echo '<td>Неизвестно</td>';
                    }

                    echo '</tr>';
                }

                echo '</table>';
                echo '</div>';
            } else {
                echo '<p style="text-align:center;">У вас пока нет заявок.</p>';
            }

            echo "<link rel='stylesheet' href='../../css/tables/tables.css'>";
            ?>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>