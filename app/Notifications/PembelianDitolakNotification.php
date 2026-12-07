<?php

namespace App\Notifications;

use App\Models\Pembelian;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PembelianDitolakNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Pembelian $pembelian,
        public readonly string $alasanPenolakan,
        public readonly string $statusPembayaran,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'pembelian_id' => $this->pembelian->id,
            'kode_pembelian' => $this->pembelian->kode_pembelian,
            'total_harga' => (float) $this->pembelian->total_harga,
            'alasan_penolakan' => $this->alasanPenolakan,
            'status_pembelian' => $this->pembelian->status,
            'status_pembayaran' => $this->statusPembayaran,
            'pesan' => "Pesanan {$this->pembelian->kode_pembelian} ditolak oleh Pengelola. Pengembalian dana sedang diproses.",
        ];
    }
}
