<?php

namespace App\Models;

use Database\Factories\ProgramRegistrationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramRegistration extends Model
{
    /** @use HasFactory<ProgramRegistrationFactory> */
    use HasFactory;

    public const STATUSES = ['new', 'contacted', 'confirmed', 'declined'];

    protected $fillable = [
        'program_id', 'registration_reference', 'full_name', 'email', 'phone', 'whatsapp_number',
        'professional_role', 'institution', 'state', 'teaching_experience', 'motivation',
        'additional_information', 'consent_at', 'payment_declared_at',
    ];

    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'payment_declared_at' => 'datetime',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
