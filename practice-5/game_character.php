<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Практика 5: Пошаговый бой с журналом событий</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 650px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-weight: bold; color: #1b365d; }
        input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .arena { display: flex; justify-content: space-between; gap: 15px; margin-bottom: 15px; }
        .fighter-box { flex: 1; padding: 12px; border-radius: 6px; background: #f8f9fa; border: 1px solid #dce1e7; }
        .fighter-enemy { background: #fff5f5; border-color: #f5c6cb; }
        .hp-bar { height: 10px; background: #e0e0e0; border-radius: 5px; overflow: hidden; margin-top: 6px; }
        .hp-fill { height: 100%; background: #2e7d32; transition: width 0.3s; }
        .hp-fill-enemy { background: #d9534f; }
        .btn-group { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 15px; }
        button { background: #1b365d; color: white; border: none; padding: 10px 14px; border-radius: 4px; cursor: pointer; font-size: 14px; }
        button:hover { background: #2b547e; }
        .btn-heal { background: #2e7d32; }
        .btn-heal:hover { background: #236326; }
        .btn-next { background: #e67e22; font-weight: bold; }
        .btn-next:hover { background: #d35400; }
        .status-banner { margin-top: 15px; padding: 12px; border-radius: 4px; font-weight: bold; }
        .victory { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .defeat { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .turn-info { margin-top: 15px; padding: 10px; background: #fff8e1; border-left: 4px solid #ffc107; border-radius: 4px; line-height: 1.5; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; max-height: 300px; overflow-y: auto; }
        ol { margin: 5px 0; padding-left: 20px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Арена: Пошаговый бой с журналом событий</h2>

    <?php
    class GameCharacter {
        const MAX_HP = 100;
        const MIN_DAMAGE = 5;
        const MAX_DAMAGE = 25;

        private $name;
        private $hp;
        private $level;
        private $log = [];

        public function __construct($name) {
            $this->name = $name;
            $this->hp = self::MAX_HP;
            $this->level = 1;
            $this->addLog("Создан персонаж «{$this->name}» (HP: {$this->hp}, уровень {$this->level}).");
        }

        public function getName() {
            return $this->name;
        }

        public function getHp() {
            return $this->hp;
        }

        public function isAlive() {
            return $this->hp > 0;
        }

        public function addLog($message) {
            $this->log[] = $message;
        }

        public function takeDamage($dmg, $attackerName = "Враг") {
            $this->hp -= $dmg;
            if ($this->hp < 0) {
                $this->hp = 0;
            }
            $this->addLog("{$attackerName} наносит {$dmg} ед. урона персонажу «{$this->name}». Осталось HP: {$this->hp}/" . self::MAX_HP . ".");
        }

        public function heal($amount) {
            $this->hp += $amount;
            if ($this->hp > self::MAX_HP) {
                $this->hp = self::MAX_HP;
            }
            $this->addLog("«{$this->name}» использует исцеление (+{$amount} HP). Текущее HP: {$this->hp}/" . self::MAX_HP . ".");
        }

        public function levelUp() {
            $this->level++;
            $this->addLog("Победа! «{$this->name}» повышает уровень до {$this->level}!");
        }

        public function __toString() {
            return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
        }

        // Магический метод перехвата атак вида attackWith...
        public function __call($name, $args) {
            if (str_starts_with($name, "attackWith")) {
                $weapon = substr($name, 10);
                $enemy = $args[0] ?? null;
                $targetName = ($enemy instanceof GameCharacter) ? $enemy->getName() : (string)$enemy;

                $dmg = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
                $this->addLog("Атака оружием {$weapon} по цели «{$targetName}»: урон {$dmg}.");

                if ($enemy instanceof GameCharacter) {
                    $enemy->takeDamage($dmg, $this->name);
                }

                return $dmg;
            }
            return "Такой способности нет.";
        }

        public function printLog() {
            echo "<b>Журнал событий боя:</b><ol>";
            foreach ($this->log as $entry) {
                echo "<li>" . htmlspecialchars($entry) . "</li>";
            }
            echo "</ol>";
        }
    }

    session_start();

    // Начало новой игры (создание героя и первого врага)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start_battle'])) {
        $heroName = trim($_POST['hero_name']);
        $enemyName = trim($_POST['enemy_name']);
        if ($heroName !== '' && $enemyName !== '') {
            $hero = new GameCharacter($heroName);
            $enemy = new GameCharacter($enemyName);
            $hero->addLog("Бой начался! Противник: «{$enemyName}».");
            $_SESSION['hero'] = $hero;
            $_SESSION['enemy'] = $enemy;
        }
    }

    // Полный сброс
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_all'])) {
        unset($_SESSION['hero'], $_SESSION['enemy']);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    // Если бой еще не начат — форма создания героя и врага
    if (!isset($_SESSION['hero'], $_SESSION['enemy'])) {
    ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="hero_name">Имя вашего героя:</label>
                <input type="text" id="hero_name" name="hero_name" value="Гвенерва" required>
            </div>
            <div class="form-group">
                <label for="enemy_name">Имя противника (врага):</label>
                <input type="text" id="enemy_name" name="enemy_name" value="Гоблин" required>
            </div>
            <button type="submit" name="start_battle">Начать бой</button>
        </form>
    <?php
    } else {
        /** @var GameCharacter $hero */
        $hero = $_SESSION['hero'];
        /** @var GameCharacter $enemy */
        $enemy = $_SESSION['enemy'];

        $turnSummary = "";

        // Призыв нового врага после победы
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['spawn_enemy']) && $hero->isAlive() && !$enemy->isAlive()) {
            $nextEnemyName = trim($_POST['next_enemy_name'] ?? 'Орк');
            if ($nextEnemyName === '') $nextEnemyName = 'Орк';
            $enemy = new GameCharacter($nextEnemyName);
            $_SESSION['enemy'] = $enemy;
            $hero->addLog("Появился новый противник: «{$nextEnemyName}»!");
            $turnSummary = "На арену вышел новый противник: <b>" . htmlspecialchars($nextEnemyName) . "</b>!";
        }

        // Обработка хода игрока (только пока оба живы)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type']) && $hero->isAlive() && $enemy->isAlive()) {
            $type = $_POST['action_type'];

            // 1. Ход игрока
            if ($type === 'sword') {
                $dmg = $hero->attackWithSword($enemy);
                $turnSummary .= "Вы атаковали мечом (<b>Sword</b>) и нанесли <b>{$dmg}</b> урона.<br>";
            } elseif ($type === 'bow') {
                $dmg = $hero->attackWithBow($enemy);
                $turnSummary .= "Вы выстрелили из лука (<b>Bow</b>) и нанесли <b>{$dmg}</b> урона.<br>";
            } elseif ($type === 'staff') {
                $dmg = $hero->attackWithMagicStaff($enemy);
                $turnSummary .= "Вы применили посох (<b>MagicStaff</b>) и нанесли <b>{$dmg}</b> урона.<br>";
            } elseif ($type === 'heal') {
                $hero->heal(20);
                $turnSummary .= "Вы восстановили <b>+20 HP</b>.<br>";
            }

            // 2. Проверяем: если враг повержен — повышаем уровень, если жив — враг атакует в ответ!
            if (!$enemy->isAlive()) {
                $hero->levelUp();
                $turnSummary .= "<span style='color:#2e7d32;'><b>Враг «" . htmlspecialchars($enemy->getName()) . "» повержен! Вы получили новый уровень.</b></span>";
            } else {
                // Ответный удар врага
                $enemyDmg = rand(GameCharacter::MIN_DAMAGE, GameCharacter::MAX_DAMAGE);
                $hero->takeDamage($enemyDmg, $enemy->getName());
                $turnSummary .= "<span style='color:#d9534f;'><b>" . htmlspecialchars($enemy->getName()) . "</b> атакует в ответ и наносит вам <b>{$enemyDmg}</b> урона!</span>";

                if (!$hero->isAlive()) {
                    $hero->addLog("Герой «{$hero->getName()}» пал в бою от руки «{$enemy->getName()}».");
                }
            }
        }
    ?>
        <!-- Карточки бойцов -->
        <div class="arena">
            <div class="fighter-box">
                <div><b><?= htmlspecialchars((string)$hero) ?></b></div>
                <div class="hp-bar">
                    <div class="hp-fill" style="width: <?= $hero->getHp() ?>%;"></div>
                </div>
            </div>
            <div class="fighter-box fighter-enemy">
                <div><b>Враг <?= htmlspecialchars($enemy->getName()) ?>: HP <?= $enemy->getHp() ?>/<?= GameCharacter::MAX_HP ?></b></div>
                <div class="hp-bar">
                    <div class="hp-fill hp-fill-enemy" style="width: <?= $enemy->getHp() ?>%;"></div>
                </div>
            </div>
        </div>

        <!-- Сообщение по итогам последнего хода -->
        <?php if ($turnSummary !== ''): ?>
            <div class="turn-info"><?= $turnSummary ?></div>
        <?php endif; ?>

        <!-- Панель действий в зависимости от состояния боя -->
        <?php if ($hero->isAlive() && $enemy->isAlive()): ?>
            <form method="POST" action="">
                <div class="btn-group">
                    <button type="submit" name="action_type" value="sword">Атака мечом (Sword)</button>
                    <button type="submit" name="action_type" value="bow">Атака луком (Bow)</button>
                    <button type="submit" name="action_type" value="staff">Атака магией (MagicStaff)</button>
                    <button type="submit" name="action_type" value="heal" class="btn-heal">Лечиться (+20 HP)</button>
                </div>
            </form>
        <?php elseif (!$enemy->isAlive()): ?>
            <div class="status-banner victory">
                Победа! Противник «<?= htmlspecialchars($enemy->getName()) ?>» побеждён!
            </div>
            <form method="POST" action="" style="margin-top: 12px; display: flex; gap: 10px;">
                <input type="text" name="next_enemy_name" placeholder="Имя следующего врага (например: Орк)" required>
                <button type="submit" name="spawn_enemy" class="btn-next" style="white-space: nowrap;">Следующий враг</button>
            </form>
        <?php else: ?>
            <div class="status-banner defeat">
                Поражение! Ваш герой пал в бою. Цикл сражения завершён.
            </div>
        <?php endif; ?>

        <form method="POST" action="" style="margin-top: 15px;">
            <button type="submit" name="reset_all" style="background: #6c757d; font-size: 12px; padding: 6px 10px;">Начать игру заново</button>
        </form>

        <div class="result">
            <?php $hero->printLog(); ?>
        </div>
    <?php
    }
    ?>
</div>

</body>
</html>