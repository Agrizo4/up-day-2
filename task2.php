<?php

interface Notifiable
{
    public function send($message);

    public function getChannel();
}
trait Formatter {
    static public $uppercase = true;
    public function format($text)
    {
        $date = date('Y-m-d H:i:s');
        if(self::$uppercase) {
            $text = mb_strtoupper($text);
        }
        return "[$date] $text";
    }
}

abstract class Notification implements Notifiable{
    use Formatter;

    protected $recipient;
    public function __construct($recipient)
    {
        $this->recipient = $recipient;
    }

    public function log($message)
    {
        $channel = $this->getChannel();
        return "{$this->format($message)} | $channel | {$this->recipient}";
    }

    abstract public function send($message);
}

class EmailNotification extends Notification
{
    public function __construct($recipient)
    {
        parent::__construct($recipient);
    }
    public function getChannel()
    {
        return 'Канал: email';
    }

    public function send($message){
        return "Письмо отправлено на: {$this->recipient}";
    }
}

class SmsNotification extends Notification
{
    public function __construct($recipient)
    {
        parent::__construct($recipient);
    }
    public function getChannel()
    {
        return 'Канал: SMS';
    }

    public function send($message){
        return "SMS на номер: {$this->recipient}";
    }
}

class PushNotification extends Notification
{
    public function __construct($recipient)
    {
        parent::__construct($recipient);
    }

    public function getChannel()
    {
        return 'Канал: Push';
    }

    public function send($message){
        return "Пуш-уведомление на: {$this->recipient}";
    }
}

function notifyAll(array $channels, $message)
{
    foreach ($channels as $channel) {
        $channel->send($message);
        echo $channel->log($message).PHP_EOL;
    }
}

$email = new EmailNotification('example@example.com');
$sms = new SmsNotification('+79999999999');
$push = new PushNotification('id_123');

$recipients = [$email, $sms, $push];

notifyAll($recipients, 'Завтра переносится пара по информатике');

Notification::$uppercase = false;

notifyAll($recipients, 'Завтра переносится пара по информатике');

