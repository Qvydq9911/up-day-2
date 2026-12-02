<?php
trait Formatter {
    public static $uppercase = false;

    public function format($text) {
        if (static::$uppercase) {
            $text = mb_strtoupper($text, "UTF-8");
        }
        return "[" . date("d.m.Y H:i:s") . "] " . $text;
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    abstract public function send($message);

    public function log($message) {
        echo $this->getChannel() . " → {$this->recipient}: "
            . $this->format($message) . "\n";
    }
}

class EmailNotification extends Notification {
    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: «{$message}»" . "\n";
    }
    public function getChannel() { return "Email"; }
}

class SmsNotification extends Notification {
    public function send($message) {
        echo "SMS на номер {$this->recipient}: «{$message}»" . "\n";
    }
    public function getChannel() { return "SMS"; }
}

class PushNotification extends Notification {
    public function send($message) {
        echo "Push на устройство {$this->recipient}: «{$message}»" . "\n";
    }
    public function getChannel() { return "Push"; }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $ch) {
        $ch->send($message);
        $ch->log($message);
    }
}

$channels = [
    new EmailNotification("student@mail.ru"),
    new SmsNotification("+7 (900) 123-45-67"),
    new PushNotification("device-42"),
];

notifyAll($channels, "Завтра переносится пара по информатике");

echo "Флаг \$uppercase = true:" . "\n";

EmailNotification::$uppercase = true;
SmsNotification::$uppercase = true;
PushNotification::$uppercase = true;

notifyAll($channels, "Завтра переносится пара по информатике");