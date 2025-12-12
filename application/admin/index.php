<?php
require_once '../auth/logic/check_auth.php';
require_once '../../database/connect.php';
require_once 'logic/edit_requests.php';

FuckYouGuest(); // Проверка прав админа

$is_login = isLogin();
$is_admin = isAdmin();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - DEKKO</title>
    <link rel="stylesheet" href="../../css/style.css">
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
                <li class="nav_li"><a href="index.php" class="button_use">Админ-панель</a></li>
                <li class="nav_li"><a href="../auth/logout.php" class="button_nav">Выход</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    <section class="admin_section">
        <div class="admin_container">
            <?php
            // Получаем все заявки
            $dbh = $conn->prepare("SELECT requests.*, users.name as user_name, users.email as user_email 
                                   FROM requests 
                                   JOIN users ON requests.user_id = users.id 
                                   ORDER BY requests.created_at DESC");
            $dbh->execute([]);

            if ($dbh->rowCount() > 0) {
                $requests = $dbh->fetchAll(PDO::FETCH_ASSOC);

                echo '<br>';
                echo '<h1 class="flex">Таблица заявок</h1>';
                echo '<div class="flex">';
                echo '<table>';
                echo '<thead>
                        <tr>
                            <th>ID</th>
                            <th>Клиент</th>
                            <th>Email</th>
                            <th>Название проекта</th>
                            <th>Описание</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Действия</th>
                            <th>Удалить</th>
                        </tr>
                      </thead>';

                foreach ($requests as $req) {
                    echo '<tr>';
                    echo '<td>' . htmlentities($req['id']) . '</td>';
                    echo '<td>' . htmlentities($req['user_name']) . '</td>';
                    echo '<td>' . htmlentities($req['user_email']) . '</td>';
                    echo '<td>' . htmlentities($req['title']) . '</td>';
                    echo '<td>' . htmlentities(mb_substr($req['description'], 0, 100)) . '...</td>';
                    echo '<td>' . date('d.m.Y H:i', strtotime($req['created_at'])) . '</td>';

                    // Покрасим статус
                    if ($req['status'] == 'pending') {
                        echo '<td style="background:rgb(238, 255, 0)">На рассмотрении</td>';
                    } else if ($req['status'] == 'accepted') {
                        echo '<td style="background:rgb(78, 248, 90)">Одобрено</td>';
                    } else if ($req['status'] == 'rejected') {
                        echo '<td style="background:rgb(252, 120, 120)">Отклонено</td>';
                    } else {
                        echo '<td>Неизвестно</td>';
                    }

                    echo '<td>
                            <div class="button-container">
                                <a style="text-decoration:none" href="?request_accept=' . $req['id'] . '">
                                    <button class="gbutton-container">Одобрить</button>
                                </a>
                                <a style="text-decoration:none" href="?request_reject=' . $req['id'] . '">
                                    <button class="rbutton-container">Отклонить</button>
                                </a>
                            </div>
                          </td>';

                    echo '<td>
                            <a style="text-decoration:none" href="?request_delete=' . $req['id'] . '" onclick="return confirm(\'Вы уверены, что хотите удалить эту заявку?\')">
                                <button class="dbutton-container">Удалить</button>
                            </a>
                          </td>';

                    echo '</tr>';
                }

                echo '</table>';
                echo '</div>';
                echo '<br>';
            } else {
                echo '<br>';
                echo 'Заявки не найдены';
            }

            echo "<link rel='stylesheet' href='../../css/tables/tables.css'>";
            ?>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>