<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 2: Корзина интернет-магазина</title>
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
    </style>
</head>
<body>

<div class="card">
    <h2>Корзина интернет-магазина</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="product_name">Название товара:</label>
            <input type="text" id="product_name" name="product_name" placeholder="Например: Смартфон" required>
        </div>
        <div class="form-group">
            <label for="product_price">Цена (руб.):</label>
            <input type="number" id="product_price" name="product_price" placeholder="Например: 12000" required>
        </div>
        <button type="submit" name="add_item">Добавить в корзину</button>
    </form>

    <?php
    class Product {
        public $title;
        public $price;

        public function __construct($title, $price) {
            $this->title = $title;
            $this->price = (float)$price;
        }

        public function printInfo() {
            return htmlspecialchars($this->title) . " — " . $this->price . " руб.";
        }
    }

    class Cart {
        private $items = [];
        public static $totalCarts = 0;

        public function __construct() {
            self::$totalCarts++;
        }

        public function addProduct(Product $p) {
            $this->items[] = $p;
        }

        public function getItems() {
            return $this->items;
        }

        public function getTotal() {
            $sum = 0;
            foreach ($this->items as $item) {
                $sum += $item->price;
            }
            return $sum;
        }

        public function getCount() {
            return count($this->items);
        }
    }

    // Запускаем сессию, чтобы корзина «помнила» добавленные товары при перезагрузках страницы
    session_start();
    if (!isset($_SESSION['cart_obj'])) {
        $_SESSION['cart_obj'] = new Cart();
    }

    // Если нажали кнопку добавления товара
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
        $title = trim($_POST['product_name']);
        $price = $_POST['product_price'];
        
        if ($title !== '' && $price !== '') {
            $newProduct = new Product($title, $price);
            $_SESSION['cart_obj']->addProduct($newProduct);
        }
    }

    $cart = $_SESSION['cart_obj'];
    $items = $cart->getItems();

    if (!empty($items)) {
        echo '<div class="result">';
        echo "<b>Электронный чек:</b><br>";
        foreach ($items as $item) {
            echo "• " . $item->printInfo() . "<br>";
        }

        echo "<br>Количество товаров: <b>" . $cart->getCount() . "</b><br>";
        $total = $cart->getTotal();
        echo "Сумма без скидки: <b>{$total} руб.</b><br>";

        if ($total > 10000) {
            $discounted = $total - ($total * 0.05);
            echo "<span style=\"color: #2e7d32;\">Скидка 5% применена (сумма > 10000)!</span><br>";
            echo "Итого к оплате: <b>{$discounted} руб.</b><br>";
        } else {
            echo "Итого к оплате: <b>{$total} руб.</b><br>";
        }
        echo '</div>';
    }
    ?>
</div>

</body>
</html>