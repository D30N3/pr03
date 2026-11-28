<?php
/** Задание 3: использование общих трейтов у несвязанных классов. */
declare(strict_types=1);

namespace Pr03\Task3;

require_once __DIR__ . '/classes/Loggable.php';
require_once __DIR__ . '/classes/View.php';

use Pr03\Shared\Loggable;
use function Pr03\View\escape;

trait Timestampable
{
    private ?\DateTimeImmutable $createdAt = null;

    public function setCreatedAt(): void
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt?->format('d.m.Y H:i:s');
    }
}

final class Order
{
    use Loggable, Timestampable;

    public function __construct(public string $item)
    {
        $this->setCreatedAt();
        $this->log('Создан заказ: ' . $this->item);
    }

    public function confirm(): void
    {
        $this->log('Заказ подтверждён: ' . $this->item);
    }
}

final class User
{
    use Loggable; // Timestampable пользователю не требуется.

    public function __construct(public string $username)
    {
        $this->log('Создан пользователь: ' . $this->username);
    }

    public function signIn(): void
    {
        $this->log('Пользователь вошёл в систему: ' . $this->username);
    }
}

// Трейт удобнее наследования: Order и User не обязаны иметь общего родителя.
// Каждый использует одну и ту же реализацию log(), сохраняя свой собственный массив $logs.
$order = new Order('Клавиатура');
$order->confirm();
$user = new User('Мария');
$user->signIn();
ob_start();
$order->printLogs();
$orderLog = ob_get_clean();
ob_start();
$user->printLogs();
$userLog = ob_get_clean();
\Pr03\View\header('Трейты Loggable и Timestampable', 'Задание 3. Несвязанные классы повторно используют готовые методы; каждый объект хранит собственный журнал.', 3);
?>
<div class="grid"><div class="card"><div class="mini">Общий код</div><div class="stat" style="font-size:23px">Loggable</div><div class="statline">log() · getLogs() · printLogs()</div></div><div class="card"><div class="mini">Время создания</div><div class="stat" style="font-size:21px">Timestampable</div><div class="statline">setCreatedAt() · getCreatedAt()</div></div><div class="card"><div class="mini">Журналы</div><div class="stat">2</div><div class="statline">независимых объекта</div></div></div>
<div class="content">
    <section class="card"><h2>Заказ: <?= escape($order->item) ?></h2><p>Создан: <strong><?= escape($order->getCreatedAt()) ?></strong></p><p><span class="tag">Loggable</span> <span class="tag alt">Timestampable</span></p><h3>printLogs()</h3><pre><?= escape($orderLog) ?></pre></section>
    <aside class="card side"><h2>Пользователь: <?= escape($user->username) ?></h2><p><span class="tag">Loggable</span></p><h3>printLogs()</h3><pre><?= escape($userLog) ?></pre></aside>
</div>
<section class="card"><h2>Пояснение</h2><p><strong>Трейт не является родительским классом:</strong> он подключает готовые свойства и методы. Поэтому <code>Order</code> может использовать сразу <code>Loggable</code> и <code>Timestampable</code>, а <code>User</code> — только <code>Loggable</code>. Их журналы остаются независимыми.</p></section>
<?php \Pr03\View\footer();
