<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordCode extends Notification
{
    public const MINUTES = 10;

    public function __construct(public readonly string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Recuperação de senha do Realizze')
            ->greeting('Olá!')
            ->line('Seu código de verificação é '.$this->code.'.')
            ->line('Ele vale por '.self::MINUTES.' minutos. Não compartilhe este código.')
            ->line('Se não solicitou a recuperação, ignore este e-mail.');
    }
}
