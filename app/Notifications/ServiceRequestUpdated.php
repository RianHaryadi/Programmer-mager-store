<?php

namespace App\Notifications;

use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceRequestUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public $serviceRequest;
    public $oldStatus;

    /**
     * Create a new notification instance.
     */
    public function __construct(ServiceRequest $serviceRequest, $oldStatus = null)
    {
        $this->serviceRequest = $serviceRequest;
        $this->oldStatus = $oldStatus ?: $serviceRequest->status;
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
        $statusLabels = [
            'pending' => 'Pending Review',
            'process' => 'Sedang Dikerjakan (Process)',
            'completed' => 'Selesai (Completed)',
            'cancelled' => 'Dibatalkan (Cancelled)',
        ];

        $statusName = $statusLabels[$this->serviceRequest->status] ?? $this->serviceRequest->status;

        $mail = (new MailMessage)
            ->subject('Update Status Layanan: ' . $this->serviceRequest->title)
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Status untuk permintaan jasa pembuatan website Anda telah diupdate oleh Admin.')
            ->line('Judul: ' . $this->serviceRequest->title)
            ->line('Status Saat Ini: **' . $statusName . '**');

        if ($this->serviceRequest->admin_notes) {
            $mail->line('Catatan dari Admin:');
            $mail->line('"' . $this->serviceRequest->admin_notes . '"');
        }

        return $mail->action('Lihat Detail Request', route('services.my-requests.show', $this->serviceRequest->id))
            ->line('Terima kasih!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'service_request_id' => $this->serviceRequest->id,
            'status' => $this->serviceRequest->status,
            'message' => 'Status request ' . $this->serviceRequest->title . ' telah diupdate menjadi ' . $this->serviceRequest->status,
        ];
    }
}
