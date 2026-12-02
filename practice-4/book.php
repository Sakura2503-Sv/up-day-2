<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 1: Класс Книга</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 500px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b365d; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; }
        .thick { color: #d9534f; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2>Добавление книги в каталог</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="title">Название книги:</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($_POST['title'] ?? 'Война и мир') ?>" required>
        </div>
        <div class="form-group">
            <label for="author">Автор:</label>
            <input type="text" id="author" name="author" value="<?= htmlspecialchars($_POST['author'] ?? 'Л. Н. Толстой') ?>" required>
        </div>
        <div class="form-group">
            <label for="year">Год издания:</label>
            <input type="number" id="year" name="year" value="<?= htmlspecialchars($_POST['year'] ?? '1869') ?>" required>
        </div>
        <div class="form-group">
            <label for="pages">Количество страниц:</label>
            <input type="number" id="pages" name="pages" value="<?= htmlspecialchars($_POST['pages'] ?? '1225') ?>" required>
        </div>
        <button type="submit">Создать объект и проверить</button>
    </form>

    <?php
    class Book {
        public $title;
        public $author;
        private $year;
        private $pages;

        public function __construct($title, $author, $year, $pages) {
            $this->title = $title;
            $this->author = $author;
            $this->setYear($year);
            $this->pages = (int)$pages;
        }

        private function validateYear($y) {
            $currentYear = (int)date("Y");
            if ((int)$y < 1450 || (int)$y > $currentYear) {
                return 0; // год неизвестен
            }
            return (int)$y;
        }

        public function getYear() {
            return $this->year;
        }

        public function setYear($y) {
            $this->year = $this->validateYear($y);
        }

        public function getInfo() {
            $yrStr = ($this->year === 0) ? "год неизвестен" : "{$this->year} г.";
            return "\"" . htmlspecialchars($this->title) . "\", " . htmlspecialchars($this->author) . ", {$yrStr}, {$this->pages} стр.";
        }

        public function isThick() {
            return $this->pages > 500;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $t = $_POST['title'];
        $a = $_POST['author'];
        $y = $_POST['year'];
        $p = $_POST['pages'];

        // Создаем объект класса Book на основе введенных данных
        $myBook = new Book($t, $a, $y, $p);

        echo '<div class="result">';
        echo "<b>Результат работы метода класса:</b><br>";
        echo $myBook->getInfo();
        
        if ($myBook->isThick()) {
            echo " <span class=\"thick\">— объёмное издание</span>";
        }
        echo '</div>';
    }
    ?>
</div>

</body>
</html>