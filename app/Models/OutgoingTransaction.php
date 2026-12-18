<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutgoingTransaction extends Model
{
    protected $fillable = [
        'user_id', 'recipient_name', 'transaction_date', 'transaction_time', 'bank_name', 'account_no', 'rupees', 'file_path', 'original_file_name', 'note',
    ];

    protected function casts(): array
    {
        return ['transaction_date' => 'date', 'rupees' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
