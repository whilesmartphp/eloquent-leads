<?php

namespace Whilesmart\Leads\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Whilesmart\Leads\Database\Factories\LeadFactory;
use Whilesmart\Leads\Enums\LeadStatus;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $attributes = [
        'status' => 'new',
        'score' => 0,
    ];

    protected $casts = [
        'status' => LeadStatus::class,
        'score' => 'integer',
        'metadata' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Lead $lead) {
            $lead->dedupe_hash = static::computeDedupeHash($lead);
        });
    }

    /**
     * A per-owner fingerprint of the lead's strongest identity. Two leads for
     * the same owner that share that identity produce the same hash, so the
     * unique index on `dedupe_hash` lets the database reject the duplicate.
     * Null when the lead carries no identifying handle or contact.
     */
    public static function computeDedupeHash(Lead $lead): ?string
    {
        $identity = $lead->source_url
            ?: $lead->handle
            ?: $lead->contact_email
            ?: $lead->contact_phone;

        if ($identity === null || $identity === '') {
            return null;
        }

        return hash('sha256', $lead->owner_type.'|'.$lead->owner_id.'|'.$identity);
    }

    public function getTable(): string
    {
        return config('leads.leads_table', 'leads');
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeForOwnerKey(Builder $query, string $ownerType, int|string $ownerId): Builder
    {
        return $query->where('owner_type', $ownerType)->where('owner_id', $ownerId);
    }

    protected static function newFactory(): LeadFactory
    {
        return LeadFactory::new();
    }
}
