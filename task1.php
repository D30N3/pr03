<?php
/** Задание 1: геометрические фигуры и полиморфизм через интерфейс. */
declare(strict_types=1);

namespace Pr03\Task1;

require_once __DIR__ . '/classes/View.php';

use function Pr03\View\escape;
use function Pr03\View\number;

interface Shape
{
    public function area(): float;
    public function perimeter(): float;
}

final class Rectangle implements Shape
{
    public function __construct(private float $width, private float $height)
    {
        if ($width <= 0 || $height <= 0) {
            throw new \InvalidArgumentException('Стороны прямоугольника должны быть положительными.');
        }
    }

    public function area(): float { return $this->width * $this->height; }
    public function perimeter(): float { return 2 * ($this->width + $this->height); }
    public function getDimensions(): string { return number($this->width) . ' × ' . number($this->height); }
}

final class Circle implements Shape
{
    public function __construct(private float $radius)
    {
        if ($radius <= 0) {
            throw new \InvalidArgumentException('Радиус круга должен быть положительным.');
        }
    }

    public function area(): float { return pi() * ($this->radius ** 2); }
    public function perimeter(): float { return 2 * pi() * $this->radius; }
    public function getDimensions(): string { return 'r = ' . number($this->radius); }
}

/** Массив одного интерфейсного типа содержит объекты разных классов. */
$shapes = [new Rectangle(4, 6), new Circle(5), new Rectangle(3, 8), new Circle(2.5)];
$totalArea = 0.0;
\Pr03\View\header('Интерфейс «Геометрическая фигура»', 'Задание 1. Четыре фигуры двух разных классов обрабатываются одинаково через методы интерфейса Shape.', 1);
?>
<div class="grid">
    <div class="card"><div class="mini">Интерфейс</div><div class="stat">Shape</div><div class="statline">area() + perimeter()</div></div>
    <div class="card"><div class="mini">Количество фигур</div><div class="stat"><?= count($shapes) ?></div><div class="statline">2 Rectangle и 2 Circle</div></div>
    <div class="card"><div class="mini">Принцип ООП</div><div class="stat" style="font-size:22px">Полиморфизм</div><div class="statline">Единый контракт, разные реализации</div></div>
</div>
<section class="card"><h2>Площадь и периметр каждой фигуры</h2><div class="table-wrap"><table><thead><tr><th>№</th><th>Тип</th><th>Размеры</th><th>Площадь</th><th>Периметр</th><th>instanceof Shape</th></tr></thead><tbody>
<?php foreach ($shapes as $i => $shape):
    $totalArea += $shape->area();
    $type = $shape instanceof Rectangle ? 'Прямоугольник' : 'Круг';
    $dimensions = $shape->getDimensions();
?>
<tr><td><?= $i + 1 ?></td><td><strong><?= escape($type) ?></strong></td><td class="num"><?= escape($dimensions) ?></td><td class="num"><?= number($shape->area()) ?></td><td class="num"><?= number($shape->perimeter()) ?></td><td><span class="tag"><?= $shape instanceof Shape ? 'true' : 'false' ?></span></td></tr>
<?php endforeach; ?>
</tbody></table></div><p>Общая площадь фигур: <strong><?= number($totalArea) ?></strong> кв. ед.</p></section>
<section class="card"><h2>Почему это полиморфизм?</h2><p>Для всех фигур вызываются <code>$shape->area()</code> и <code>$shape->perimeter()</code>. При этом прямоугольник и круг используют разные формулы. Функции и цикл работают с контрактом <code>Shape</code>, а не зависят от конкретного класса.</p></section>
<?php \Pr03\View\footer();
