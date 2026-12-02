<?php
declare(strict_types=1);

trait Formatter
{
    public static bool $uppercase = false;

    public function format(string $text): string
    {
        if (self::$uppercase) {
            $text = mb_strtoupper($text);
        }
        return sprintf("[%s] %s", date("Y-m-d H:i:s"), $text);
    }
}

interface Notifiable
{
    public function send(string $message): void;

    public function getChannel(): string;
}

abstract class Notification implements Notifiable
{
    use Formatter;

    protected string $recipient;

    public function __construct(string $recipient)
    {
        $this->recipient = $recipient;
    }

    public function log(string $message): void
    {
        echo "Канал: " . $this->getChannel() . PHP_EOL;
        echo "Получатель: " . $this->recipient . PHP_EOL;
        echo $this->format($message) . PHP_EOL;
        echo PHP_EOL;
    }

    abstract public function send(string $message): void;
}

class EmailNotification extends Notification
{
    private string $channel = "email";

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function send(string $message): void
    {
        echo "[send] Письмо отправлено на $this->recipient" . PHP_EOL;
    }
}

class SmsNotification extends Notification
{
    private string $channel = "sms";

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function send(string $message): void
    {
        echo "[send] SMS на номер $this->recipient" . PHP_EOL;
    }
}

class PushNotification extends Notification
{
    private string $channel = "push";

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function send(string $message): void
    {
        echo "[send] Пуш уведомление на $this->recipient" . PHP_EOL;
    }
}

function notifyAll(array $channels, string $message): void
{
    foreach ($channels as $channel) {
        if (!($channel instanceof Notifiable)) {
            echo "$channel не Notifiable" . PHP_EOL;
            continue;
        }

        $channel->send($message);
        $channel->log($message);
    }
}

$channels = [new EmailNotification("e@e"), new SmsNotification("+7 (777) 777 77 77"), new PushNotification("banan4iki")];
$message = "Завтра переносится пара по информатике";
notifyAll($channels, $message);

Notification::$uppercase = true;

notifyAll($channels, $message);