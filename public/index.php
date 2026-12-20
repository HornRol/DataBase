<?php
$title = 'Головна сторінка';
?>
<!DOCTYPE html>
<html lang="uk">
<head><meta charset="UTF-8"><title><?= $title ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require_once __DIR__ . '/../src/views/header.php'; ?>

<main>
<h2>Лабораторна робота №4</h2>

<h3>Розробка вебінтерфейсу для роботи з базою даних</h3>

<p>
    Вебзастосунок призначений для управління базою
    даних університету з використанням PHP та MySQL.
</p>

<h3>Інструкція користувача</h3>

<p>
    Для роботи з базою даних виберіть необхідну
    таблицю в навігаційній панелі.
</p>

<p>Доступні такі операції:</p>

<ul>
    <li>Перегляд записів.</li>
    <li>Додавання нових записів.</li>
    <li>Редагування наявних записів.</li>
    <li>Видалення записів.</li>
</ul>

</main>
</body>
</html>
