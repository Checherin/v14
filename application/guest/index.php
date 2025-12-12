<?php
require_once '../auth/logic/check_auth.php';

$is_login = isLogin();
$is_admin = isAdmin();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DEKKO - производство мебели на заказ в Находке. Изготовление качественной мебели по индивидуальным размерам с доставкой и установкой.">
    <meta name="keywords" content="мебель на заказ, производство мебели, изготовление мебели, купить мебель, мебель находка">
    <title>DEKKO - Мебель на заказ | Производство и изготовление мебели</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<header class="header">
    <div class="header_block">
        <h1 class="logo"><a href="index.php">DEKKO</a></h1>
        <nav class="nav_menu">
            <ul class="nav_spisok">
                <li class="nav_li"><a href="index.php" class="button_use">Главная</a></li>
                <li class="nav_li"><a href="about.php" class="button_nav">О нас</a></li>
                <li class="nav_li"><a href="gallery.php" class="button_nav">Галерея</a></li>
                <li class="nav_li"><a href="services.php" class="button_nav">Услуги</a></li>
                <li class="nav_li"><a href="contacts.php" class="button_nav">Контакты</a></li>

                <?php if (!$is_login): ?>
                    <li class="nav_li"><a href="../auth/login.php" class="button_nav">Вход</a></li>
                <?php elseif ($is_admin): ?>
                    <li class="nav_li"><a href="../admin/index.php" class="button_nav">Админ-панель</a></li>
                    <li class="nav_li"><a href="../auth/logout.php" class="button_nav">Выход</a></li>
                <?php else: ?>
                    <li class="nav_li"><a href="../user/profile.php" class="button_nav">Личный кабинет</a></li>
                    <li class="nav_li"><a href="../auth/logout.php" class="button_nav">Выход</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

    <main>
        <!-- Херо банер -->
        <section class="index">
            <div class="index_block">
                <div class="index_text">
                    <h2 class="index_title">Производство мебели на заказ в Находке</h2>
                    <p class="index_comment"><b>Изготовление качественной мебели по индивидуальным размерам от идеи до установки</b></p>
                    <p class="index_voda">
                        DEKKO — это профессиональное производство мебели с полным циклом работ. 
                        Мы специализируемся на изготовлении мебели на заказ для дома и офиса. 
                        Наша компания предлагает индивидуальный подход к каждому проекту: от разработки дизайна до монтажа готовой мебели. 
                        Работаем с качественными материалами и предоставляем гарантию на всю продукцию.
                    </p>
                    <button class="button index_button"><a href="services.php">Заказать мебель</a></button>
                </div>
                <div class="index_image">
                    <img src="../photo/hero/hero-main.jpg" alt="Производство мебели DEKKO">
                </div>
            </div>
        </section>

        <!-- Преимущества -->
        <section class="advantages">
            <div class="advantages_block">
                <h2 class="advantages_title">Почему выбирают нашу мебель</h2>
                <p class="advantages_voda">
                    DEKKO предлагает комплексный подход к производству мебели на заказ. 
                    Мы создаем качественную мебель, которая идеально впишется в ваш интерьер. 
                    Наше производство оснащено современным оборудованием для изготовления мебели любой сложности.
                </p>
                <div class="advantages_list">
                    <div class="advantage">
                        <img src="../photo/hero/advantage-design.png" class="advantage_icon" alt="Индивидуальный дизайн мебели">
                        <h3 class="advantage_title">Индивидуальный дизайн</h3>
                        <p class="advantage_comment">Разрабатываем уникальные проекты мебели с учетом ваших пожеланий и размеров помещения.</p>
                    </div>
                    <div class="advantage">
                        <img src="../photo/hero/advantage-quality.png" class="advantage_icon" alt="Качественная мебель">
                        <h3 class="advantage_title">Высокое качество</h3>
                        <p class="advantage_comment">Используем только проверенные материалы и фурнитуру при производстве мебели.</p>
                    </div>
                    <div class="advantage">
                        <img src="../photo/hero/advantage-guarantee.png" class="advantage_icon" alt="Гарантия на мебель">
                        <h3 class="advantage_title">Гарантия качества</h3>
                        <p class="advantage_comment">Предоставляем гарантию на всю изготовленную мебель и выполненные работы.</p>
                    </div>
                    <div class="advantage">
                        <img src="../photo/hero/advantage-price.png" class="advantage_icon" alt="Доступные цены на мебель">
                        <h3 class="advantage_title">Доступные цены</h3>
                        <p class="advantage_comment">Прямое производство мебели без посредников — справедливые цены для наших клиентов.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Галерея -->
        <section class="gallery">
            <div class="gallery_block">
                <h2 class="gallery_title">Примеры нашей мебели</h2>
                <p class="gallery_voda">
                    Посмотрите примеры мебели, которую мы изготовили для наших клиентов. 
                    Каждый проект — это результат профессионального производства мебели на заказ с учетом всех пожеланий заказчика. 
                    В нашей галерее представлена мебель для кухни, спальни, гостиной и других помещений.
                </p>
                <div class="gallery_list">
                    <img src="../photo/gallery/gallery-1.jpg" alt="Кухонная мебель на заказ">
                    <img src="../photo/gallery/gallery-2.jpg" alt="Мебель для гостиной">
                    <img src="../photo/gallery/gallery-3.jpg" alt="Спальная мебель на заказ">
                    <img src="../photo/gallery/gallery-4.jpg" alt="Мебель для прихожей">
                    <img src="../photo/gallery/gallery-5.jpg" alt="Детская мебель">
                    <img src="../photo/gallery/gallery-6.jpg" alt="Офисная мебель">
                </div>
                <button class="gallery_button"><a href="gallery.php">Смотреть всю мебель</a></button>
            </div>
        </section>

        <!-- Отзывы -->
        <section class="review-section">
            <div class="review_block">
                <h2 class="review_title">Отзывы о нашей мебели</h2>
                <p class="review_voda">
                    Наши клиенты выбирают DEKKO за качественное производство мебели и профессиональный подход. 
                    Читайте отзывы тех, кто уже заказал мебель в нашей компании и остался доволен результатом.
                </p>
                <div class="review_list">
                    <div class="review">
                        <p class="review_text">
                            "Заказывали кухонную мебель на заказ в DEKKO. Результат превзошел все ожидания! 
                            Качественное производство, точное изготовление по размерам. Рекомендую эту компанию!"
                        </p>
                        <p class="review_user">- Анна Е.</p>
                    </div>
                    <div class="review">
                        <p class="review_text">
                            "Отличное производство мебели! Заказали шкаф-купе и кровать. 
                            Все сделали быстро, качественно установили. Мебель выглядит дорого и служит отлично."
                        </p>
                        <p class="review_user">- Сергей А.</p>
                    </div>
                    <div class="review">
                        <p class="review_text">
                            "Изготовление мебели в DEKKO — это настоящий профессионализм. 
                            Сделали мебель для всей квартиры. Качество на высоте, цены адекватные."
                        </p>
                        <p class="review_user">- Дмитрий И.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php include '../../components/footer.php'; ?>

</body>
</html>