<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Практика 6: Система уведомлений</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 650px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-weight: bold; color: #1b365d; }
        input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .checkbox-group { display: flex; align-items: center; gap: 8px; margin-bottom: 15px; }
        .checkbox-group input { width: auto; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 14px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; }
        ul { margin: 5px 0; padding-left: 20px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Система многоканальных уведомлений</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="msg">Текст сообщения для рассылки:</label>
            <input type="text" id="msg" name="msg" value="<?= htmlspecialchars($_POST['msg'] ?? 'Завтра переносится пара по информатике') ?>" required>
        </div>
        <div class="checkbox-group">
            <input type="checkbox" id="uppercase" name="uppercase" <?= isset($_POST['uppercase']) ? 'checked' : '' ?>>
            <label for="uppercase" style="margin-bottom:0; font-weight:normal;">Вывести текст ЗАГЛАВНЫМИ буквами (через трейт)</label>
        </div>
        <button type="submit">Разослать уведомления</button>
    </form>

    <?php
    // 1. Трейт Formatter
    trait Formatter {
        public static $uppercaseFlag = false;

        public function format($text) {
            $formatted = self::$uppercaseFlag ? mb_strtoupper($text) : $text;
            $time = date("d.m.Y H:i:s");
            return "[$time] $formatted";
        }
    }

    // 2. Интерфейс Notifiable
    interface Notifiable {
        public function send($message);
        public function getChannel();
    }

    // 3. Абстрактный класс Notification
    abstract class Notification implements Notifiable {
        use Formatter;

        protected $recipient;

        public function __construct($recipient) {
            $this->recipient = $recipient;
        }

        public function log($message) {
            $formattedText = $this->format($message);
            echo "<li>[Канал: <b>" . $this->getChannel() . "</b> | Получатель: <b>{$this->recipient}</b>] — {$formattedText}</li>";
        }

        abstract public function send($message);
    }

    // 4. Классы-потомки
    class EmailNotification extends Notification {
        public function send($message) {
            return "Письмо отправлено на email: {$this->recipient}. Текст: «{$message}»";
        }
        public function getChannel() {
            return "Email";
        }
    }

    class SmsNotification extends Notification {
        public function send($message) {
            return "SMS отправлено на номер: {$this->recipient}. Текст: «{$message}»";
        }
        public function getChannel() {
            return "SMS";
        }
    }

    class PushNotification extends Notification {
        public function send($message) {
            return "Push-уведомление отправлено устройству: {$this->recipient}. Текст: «{$message}»";
        }
        public function getChannel() {
            return "Push";
        }
    }

    // 5. Функция рассылки
    function notifyAll(array $channels, $message) {
        echo "<b>Результаты рассылки:</b><ul>";
        foreach ($channels as $ch) {
            // Вызываем send() и log()
            $ch->send($message);
            $ch->log($message);
        }
        echo "</ul>";
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $messageText = $_POST['msg'];
        Formatter::$uppercaseFlag = isset($_POST['uppercase']);

        // Создаем каналы с получателями
        $channelsList = [
            new EmailNotification("student@college.ru"),
            new SmsNotification("+7 (999) 123-45-67"),
            new PushNotification("Android-Device-ID-9876")
        ];

        echo '<div class="result">';
        notifyAll($channelsList, $messageText);
        echo '</div>';
    }
    ?>
</div>

</body>
</html>