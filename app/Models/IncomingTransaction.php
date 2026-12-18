<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomingTransaction extends Model
{
    protected $fillable = [
        'user_id', 'transaction_id', 'withdrawal_amount', 'service_fee', 'estimated_amount_received',
        'transaction_type', 'status', 'file_path', 'original_file_name', 'transaction_datetime', 'note',
    ];

    protected function casts(): array
    {
        return [
            'withdrawal_amount' => 'decimal:2',
            'service_fee' => 'decimal:2',
            'estimated_amount_received' => 'decimal:2',
            'transaction_datetime' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
