<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GatewayWebhook extends Model
{
    protected $table = 'gateway_webhooks';

    protected $fillable = [
        'gateway',
        'event_id',
        'referensi_tipe',
        'referensi_id',
        'event_type',
        'payload',
        'status',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'processed_at' => 'datetime',
        ];
    }
}
