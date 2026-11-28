<?php
declare(strict_types=1);

namespace Pr03\View;

function escape(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function number(float $value, int $digits = 2): string
{
    return number_format($value, $digits, '.', ' ');
}

function header(string $heading, string $subtitle, int $active = 0): void
{
    $pages = [0 => ['index.php', 'Главная'], 1 => ['task1.php', '01 · Фигуры'], 2 => ['task2.php', '02 · Интерфейсы'], 3 => ['task3.php', '03 · Трейты'], 4 => ['task4.php', '04 · Композиция']];
    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . escape($heading) . ' — Практическая работа №6</title><link rel="stylesheet" href="style.css"></head><body><main class="layout">';
    echo '<div class="topbar"><div class="brand">PHP <span>/</span> ООП</div><div class="pill">Практическая №6 · pr03</div></div>';
    echo '<section class="hero"><div class="eyebrow">Интерфейсы · трейты · композиция</div><h1>' . escape($heading) . '</h1><p>' . escape($subtitle) . '</p></section><nav class="nav">';
    foreach ($pages as $id => $page) {
        echo '<a ' . ($id === $active ? 'class="current" ' : '') . 'href="' . escape($page[0]) . '">' . escape($page[1]) . '</a>';
    }
    echo '</nav>';
}

function footer(): void
{
    echo '<footer class="footer"><span>Учебная практическая работа по PHP · 2026</span><span>PHP ' . escape(PHP_VERSION) . ' · код выполнен на сервере</span></footer></main></body></html>';
}
