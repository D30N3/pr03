<?php
/** Задание 4: разрешение конфликта трейтов и композиция (части A и Б). */
declare(strict_types=1);

namespace Pr03\Task4;

require_once __DIR__ . '/classes/Loggable.php'; // Loggable — тот же трейт, что в задании 3.
require_once __DIR__ . '/classes/View.php';

use function Pr03\View\escape;

trait JsonExporter
{
    public function describe(): string
    {
        // Только публичные свойства объекта, в соответствии с идеей экспорта.
        return (string) json_encode(get_object_vars($this), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}

trait XmlExporter
{
    public function describe(): string
    {
        $parts = [];
        foreach (get_object_vars($this) as $key => $value) {
            $safeValue = htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $parts[] = '<' . $key . '>' . $safeValue . '</' . $key . '>';
        }
        return '<report>' . implode('', $parts) . '</report>';
    }
}

final class Report
{
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter; // Выбираем метод по умолчанию.
        XmlExporter::describe as describeAsXml;     // Сохраняем второй метод под псевдонимом.
    }

    public function __construct(public string $title, public int $items) {}
}

trait CrudOperations
{
    // Вложенный трейт: передаёт классу Product также методы из Loggable (задание 3).
    use \Pr03\Shared\Loggable;

    /** @var array<string, array<string, mixed>> */
    private array $records = [];

    public function create(string $id, array $data): void
    {
        if (isset($this->records[$id])) {
            throw new \InvalidArgumentException('Запись уже существует: ' . $id);
        }
        $this->records[$id] = $data;
        $this->log('Создана запись ' . $id);
    }

    public function read(string $id): ?array
    {
        $this->log('Запрошена запись ' . $id);
        return $this->records[$id] ?? null;
    }

    public function update(string $id, array $data): bool
    {
        if (!isset($this->records[$id])) {
            return false;
        }
        $this->records[$id] = $data;
        $this->log('Обновлена запись ' . $id);
        return true;
    }

    public function delete(string $id): bool
    {
        if (!isset($this->records[$id])) {
            return false;
        }
        unset($this->records[$id]);
        $this->log('Удалена запись ' . $id);
        return true;
    }
}

final class Product
{
    use CrudOperations; // Получает create/read/update/delete и log/getLogs/printLogs.
    public function __construct(public string $name, public float $price) {}
}

$report = new Report('Продажи за ноябрь', 12);
$product = new Product('Монитор', 19000.0);
$product->create('product-01', ['name' => $product->name, 'price' => $product->price]);
$firstRecord = $product->read('product-01');
$product->update('product-01', ['name' => $product->name, 'price' => 17500.0]);
$updatedRecord = $product->read('product-01');
$product->delete('product-01');
$deletedRecord = $product->read('product-01');
\Pr03\View\header('Конфликт и композиция трейтов', 'Задание 4. Часть A: insteadof/as у экспортёров. Часть Б: CrudOperations использует Loggable из задания 3.', 4);
?>
<section class="card"><div class="mini">Часть А · разрешение конфликтов</div><h2>JsonExporter + XmlExporter в Report</h2><p><code>JsonExporter::describe insteadof XmlExporter</code> — основной способ экспорта. <code>XmlExporter::describe as describeAsXml</code> — альтернативный.</p>
<div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr))"><div><h3><span class="tag">describe() → JSON</span></h3><pre><?= escape($report->describe()) ?></pre></div><div><h3><span class="tag alt">describeAsXml() → XML</span></h3><pre><?= escape($report->describeAsXml()) ?></pre></div></div></section>
<section class="card"><div class="mini">Часть Б · композиция трейтов</div><h2>CrudOperations → Loggable → Product</h2><p>Класс <code>Product</code> использует только <code>CrudOperations</code>, но получает ещё и <code>log()</code>, <code>getLogs()</code> и <code>printLogs()</code> из вложенного трейта <code>Loggable</code>.</p>
<div class="table-wrap"><table><thead><tr><th>Действие</th><th>Результат</th></tr></thead><tbody><tr><td>create('product-01')</td><td><span class="tag">Запись создана</span></td></tr><tr><td>read('product-01')</td><td><?= escape((string) json_encode($firstRecord, JSON_UNESCAPED_UNICODE)) ?></td></tr><tr><td>update('product-01')</td><td><?= escape((string) json_encode($updatedRecord, JSON_UNESCAPED_UNICODE)) ?></td></tr><tr><td>delete('product-01')</td><td><span class="tag">Запись удалена</span></td></tr><tr><td>read() после удаления</td><td><?= $deletedRecord === null ? 'null — записи нет' : 'Ошибка' ?></td></tr><tr><td>method_exists($product, 'getLogs')</td><td><span class="tag"><?= method_exists($product, 'getLogs') ? 'true' : 'false' ?></span></td></tr></tbody></table></div>
<h3>Логи Product (из вложенного трейта)</h3><pre><?= escape(implode(PHP_EOL, $product->getLogs())) ?></pre></section>
<?php \Pr03\View\footer();
