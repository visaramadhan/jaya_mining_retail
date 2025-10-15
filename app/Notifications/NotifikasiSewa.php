<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotifikasiSewa extends Notification
{
    use Queueable;

    protected $sewa;

    /**
     * Create a new notification instance.
     */
    public function __construct($sewa)
    {
        //
        $this->sewa = $sewa;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        return [
            'no_transaksi' => $this->sewa->no_transaksi,
            'status_pkp' => $this->sewa->status_pkp,
            'nama_customer' => $this->sewa->nama_customer,
            'tgl_selesai_sewa' => $this->sewa->tgl_selesai_sewa,
        ];
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
