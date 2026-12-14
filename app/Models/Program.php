<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'featured_image', 'target_audience', 'duration', 'status',
        'cohort', 'delivery_mode', 'starts_on', 'ends_on', 'session_schedule', 'investment_amount',
        'facilitator_name', 'facilitator_title', 'dates_confirmed', 'registrations_open', 'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'dates_confirmed' => 'boolean',
            'registrations_open' => 'boolean',
            'investment_amount' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProgramImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(ProgramRegistration::class);
    }

    public function acceptsRegistrations(): bool
    {
        return $this->status === 'published' && $this->registrations_open;
    }

    public function publicUrl(): string
    {
        if ($this->slug === 'spark-teacher-academy') {
            return route('programs.academy');
        }

        return route('programs.show', $this);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        return parent::resolveRouteBindingQuery($query, $value, $field)->published();
    }
}
