<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;



class PaymentExpiring extends Notification
{
    use Queueable;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Pembayaran Akan Kadaluarsa')
            ->line("Order: {$this->order->order_number}")
            ->line('Segera selesaikan pembayaran sebelum waktu habis!')
            ->action('Bayar Sekarang', url('/checkout'))
            ->line('Terima kasih sudah memesan di Anavica!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_number' => $this->order->order_number,
            'status' => 'expiring'
        ];
    }
}
