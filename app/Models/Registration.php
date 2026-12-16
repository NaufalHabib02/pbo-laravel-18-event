<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        'ticket_id',
        'registration_code',
        'status',
        'payment_method',
        'payment_reference',
        'paid_at',
        'verified_by',
        'total_price',
        'registered_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'paid_at' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    // Relasi ke peserta
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke event
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Relasi ke tiket
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    // Relasi ke data check-in
    public function checkIn(): HasOne
    {
        return $this->hasOne(CheckIn::class);
    }

    // Relasi ke sertifikat
    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    // Relasi ke admin yang mengonfirmasi pembayaran
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
