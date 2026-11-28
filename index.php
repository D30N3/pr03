<?php
declare(strict_types=1);
require_once __DIR__ . '/classes/View.php';
\Pr03\View\header('Практическая работа №6', 'Четыре PHP-задания: полиморфизм через интерфейсы, несколько интерфейсов, повторное использование кода через трейты и разрешение конфликтов.', 0);
?>
<section class="grid">
    <article class="card"><div class="mini">Задание 1</div><h2>Геометрическая фигура</h2><p>Интерфейс Shape; прямоугольники и круги. Рассчитываем площади и периметры.</p><a href="task1.php">Посмотреть результат →</a></article>
    <article class="card"><div class="mini">Задание 2</div><h2>Два интерфейса</h2><p>Article реализует Loggable и Storable. Сохранение статьи и журнал событий.</p><a href="task2.php">Посмотреть результат →</a></article>
    <article class="card"><div class="mini">Задание 3</div><h2>Трейты</h2><p>Loggable, Timestampable; заказ и пользователь с собственными журналами.</p><a href="task3.php">Посмотреть результат →</a></article>
</section>
<article class="card"><div class="mini">Задание 4 · Части A и Б</div><h2>Конфликт и вложенные трейты</h2><p>JsonExporter и XmlExporter: <code>insteadof</code> и <code>as</code>; CrudOperations использует трейт Loggable из задания 3.</p><a href="task4.php">Посмотреть результат →</a></article>
<div class="notice">Каждая задача также открывается отдельно по адресу <code>http://127.0.0.1:8000/task1.php</code> … <code>task4.php</code>. Примеры действительно выполняются в PHP, а не являются статической HTML-имитацией.</div>
<?php \Pr03\View\footer();
