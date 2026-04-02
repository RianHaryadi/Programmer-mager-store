<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pembayaran Diterima - Link Download: ' . $this->order->order_number)
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Kabar baik! Pembayaran untuk order ' . $this->order->order_number . ' telah kami verifikasi.')
            ->line('File aplikasi/template yang Anda pesan sudah dapat diunduh sekarang.')
            ->action('Download Template Anda', route('orders.show', $this->order->id))
            ->line('Link unduhan ini hanya berlaku selama 48 jam dan dibatasi maksimal 3x download demi keamanan.')
            ->line('Terima kasih atas kepercayaannya!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'message' => 'Payment for order ' . $this->order->order_number . ' has been confirmed.',
        ];
    }
}
