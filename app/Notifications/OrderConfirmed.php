<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmed extends Notification implements ShouldQueue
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
            ->subject('Order Berhasil Dibuat: ' . $this->order->order_number)
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Terima kasih telah berbelanja di Programmer Mager.')
            ->line('Order Anda dengan nomor ' . $this->order->order_number . ' telah kami terima dan saat ini berstatus PENDING.')
            ->line('Silakan lakukan pembayaran sebesar Rp ' . number_format($this->order->total, 0, ',', '.') . ' ke rekening yang tertera di halaman checkout, lalu upload bukti transfer Anda.')
            ->action('Lihat Detail Order & Upload Bukti', route('orders.show', $this->order->id))
            ->line('Jika ada pertanyaan, jangan ragu untuk membalas email ini.');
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
            'message' => 'Order ' . $this->order->order_number . ' pending payment.',
        ];
    }
}
