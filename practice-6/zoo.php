<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Практика 6: Зоопарк (Наследование и абстракция)</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 600px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-weight: bold; color: #1b365d; }
        select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 14px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; }
    </style>
</head>
<body>

<div class="card">
    <h2>Зоопарк: Наследование и интерфейсы</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="animal_type">Выберите животное для добавления в зоопарк:</label>
            <select id="animal_type" name="animal_type">
                <option value="dog">Собака (Dog — домашнее)</option>
                <option value="cat">Кошка (Cat — домашнее)</option>
                <option value="cow">Корова (Cow — дикое/сельскохозяйственное)</option>
            </select>
        </div>
        <button type="submit" name="add_animal">Добавить в зоопарк</button>
        <button type="submit" name="reset_zoo" style="background: #6c757d; margin-left: 10px;">Сбросить зоопарк</button>
    </form>

    <?php
    // Интерфейс домашнего питомца
    interface Pet {
        public function play();
    }

    // Абстрактный класс Animal
    abstract class Animal {
        protected $name;

        public function __construct($name) {
            $this->name = $name;
        }

        abstract public function makeSound();

        public function introduce() {
            return "Меня зовут <b>{$this->name}</b>, и я говорю: <i>" . $this->makeSound() . "</i>";
        }
    }

    // Класс Dog (наследует Animal, реализует Pet)
    class Dog extends Animal implements Pet {
        public function makeSound() {
            return "Гав!";
        }
        public function play() {
            return "🐶 Собака «{$this->name}» радостно приносит мячик!";
        }
    }

    // Класс Cat (наследует Animal, реализует Pet)
    class Cat extends Animal implements Pet {
        public function makeSound() {
            return "Мяу!";
        }
        public function play() {
            return "🐱 Кошка «{$this->name}» игриво гоняет клубок ниток!";
        }
    }

    // Класс Cow (наследует Animal, интерфейс Pet НЕ реализует)
    class Cow extends Animal {
        public function makeSound() {
            return "Му-у!";
        }
    }

    session_start();

    // Инициализация зоопарка по умолчанию, если пустой
    if (!isset($_SESSION['zoo'])) {
        $_SESSION['zoo'] = [
            new Dog("Бобик"),
            new Cat("Мурка"),
            new Cow("Зорька")
        ];
    }

    // Добавление нового животного
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['add_animal'])) {
            $type = $_POST['animal_type'];
            if ($type === 'dog') {
                $_SESSION['zoo'][] = new Dog("Рекс");
            } elseif ($type === 'cat') {
                $_SESSION['zoo'][] = new Cat("Барсик");
            } elseif ($type === 'cow') {
                $_SESSION['zoo'][] = new Cow("Бурёнка");
            }
        } elseif (isset($_POST['reset_zoo'])) {
            $_SESSION['zoo'] = [
                new Dog("Бобик"),
                new Cat("Мурка"),
                new Cow("Зорька")
            ];
        }
    }

    $zoo = $_SESSION['zoo'];

    echo '<div class="result">';
    echo "<b>1. Знакомство со всеми обитателями зоопарка (метод introduce):</b><br><ul>";
    foreach ($zoo as $animal) {
        echo "<li>" . $animal->introduce() . "</li>";
    }
    echo "</ul>";

    echo "<hr><b>2. Игры с питомцами (проверка через instanceof Pet):</b><br><ul>";
    foreach ($zoo as $animal) {
        if ($animal instanceof Pet) {
            echo "<li>" . $animal->play() . "</li>";
        }
    }
    echo "</ul>";
    echo '</div>';
    ?>
</div>

</body>
</html>