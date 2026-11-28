<?php
/** Задание 2: два интерфейса у одного класса. */
declare(strict_types=1);

namespace Pr03\Task2;

require_once __DIR__ . '/classes/View.php';

use function Pr03\View\escape;

interface Loggable
{
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable
{
    public function save(): bool;
    public function load(int $id): mixed;
}

final class Article implements Loggable, Storable
{
    /** @var list<string> */
    private array $logs = [];

    public function __construct(public string $title, public string $text) {}

    public function log(string $message): void
    {
        $this->logs[] = '[' . date('d.m.Y H:i:s') . '] ' . $message;
    }

    public function getLogs(): array { return $this->logs; }

    public function save(): bool
    {
        // Имитация сохранения: базы данных по условию нет.
        $this->log('Статья сохранена: ' . $this->title);
        return true;
    }

    public function load(int $id): mixed
    {
        // По условию load() возвращает заглушку, а не реально читает БД.
        return 'Заглушка: загрузка статьи ID=' . $id;
    }
}

/** Параметр — интерфейс: сюда подойдёт любой объект с методом save(). */
function process(Storable $item): void
{
    echo $item->save() ? 'process(Storable): сохранение успешно!' : 'process(Storable): ошибка сохранения';
}

$article = new Article('Интерфейсы в PHP', 'Один класс может реализовывать несколько контрактов.');
$article->log('Создана статья «' . $article->title . '»');
ob_start();
process($article);
$processResult = ob_get_clean();
$loaded = $article->load(42);
\Pr03\View\header('Два интерфейса: Loggable + Storable', 'Задание 2. Класс Article реализует сразу два интерфейса, журнал хранится в приватном массиве.', 2);
?>
<div class="grid">
    <div class="card"><div class="mini">Интерфейс №1</div><div class="stat" style="font-size:24px">Loggable</div><div class="statline">log() / getLogs()</div></div>
    <div class="card"><div class="mini">Интерфейс №2</div><div class="stat" style="font-size:24px">Storable</div><div class="statline">save() / load()</div></div>
    <div class="card"><div class="mini">Один объект</div><div class="stat">2</div><div class="statline">реализованных контракта</div></div>
</div>
<section class="card"><h2>Демонстрация Article</h2><p><strong>Название:</strong> <?= escape($article->title) ?></p><p><strong>Текст:</strong> <?= escape($article->text) ?></p><p><span class="tag">save() = true</span> <span class="tag alt">load(42) — заглушка</span></p><pre><?= escape($processResult . "\n" . $loaded) ?></pre></section>
<section class="card"><h2>Журнал событий</h2><pre><?= escape(implode(PHP_EOL, $article->getLogs())) ?></pre><p>Проверка типов: <code>$article instanceof Loggable</code> = <strong><?= $article instanceof Loggable ? 'true' : 'false' ?></strong>; <code>instanceof Storable</code> = <strong><?= $article instanceof Storable ? 'true' : 'false' ?></strong>.</p></section>
<?php \Pr03\View\footer();
