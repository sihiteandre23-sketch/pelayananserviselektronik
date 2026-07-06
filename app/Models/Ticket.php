<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'user_id',
        'description',
        'photo_path',
        'status',
        'service_fee',
        'spareparts_used',
        'grand_total'
    ];

    protected $casts = [
        'spareparts_used' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
