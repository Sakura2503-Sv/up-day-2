<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Практика 5: Класс Дробь</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 500px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b365d; }
        input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; }
        .warning { color: #d9534f; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Математическая дробь (Fraction)</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="num">Числитель:</label>
            <input type="number" id="num" name="num" value="<?= htmlspecialchars($_POST['num'] ?? '3') ?>" required>
        </div>
        <div class="form-group">
            <label for="den">Знаменатель:</label>
            <input type="number" id="den" name="den" value="<?= htmlspecialchars($_POST['den'] ?? '4') ?>" required>
        </div>
        <button type="submit">Создать дробь</button>
    </form>

    <?php
    class Fraction {
        const DEFAULT_DENOMINATOR = 1;

        private $numerator;
        private $denominator;
        public $warningMsg = "";

        public function __construct($numerator, $denominator) {
            $this->numerator = (int)$numerator;
            
            if ((int)$denominator === 0) {
                $this->warningMsg = "Предупреждение: Знаменатель равен 0! Заменен на константу " . self::DEFAULT_DENOMINATOR . ".";
                $this->denominator = self::DEFAULT_DENOMINATOR;
            } else {
                $this->denominator = (int)$denominator;
            }
        }

        public function __toString() {
            return "{$this->numerator}/{$this->denominator}";
        }

        public function toDecimal() {
            return round($this->numerator / $this->denominator, 2);
        }

        public function __get($name) {
            switch ($name) {
                case "decimal":
                    return $this->toDecimal();
                case "numerator":
                    return $this->numerator;
                case "denominator":
                    return $this->denominator;
                default:
                    return "нет такого свойства";
            }
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $n = $_POST['num'];
        $d = $_POST['den'];

        $fraction = new Fraction($n, $d);

        echo '<div class="result">';
        if (!empty($fraction->warningMsg)) {
            echo "<div class=\"warning\">{$fraction->warningMsg}</div>";
        }
        echo "Вывод через echo (__toString): <code>" . $fraction . "</code><br>";
        echo "Десятичное значение (->decimal): <code>" . $fraction->decimal . "</code><br>";
        echo "Проверка свойства numerator: <code>" . $fraction->numerator . "</code><br>";
        echo "Проверка несуществующего свойства (->test): <code>" . $fraction->test . "</code>";
        echo '</div>';
    }
    ?>
</div>

</body>
</html>