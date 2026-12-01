<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class TestRecord extends Model
{
    protected $fillable = [
        'appliance_id',
        'test_category_id',
        'user_id',
        'interval_rule_id',
        'tested_on',
        'result',
        'earth_continuity_ohms',
        'insulation_resistance_mohms',
        'rcd_trip_time_ms',
        'notes',
        'next_due_date',
    ];

    protected function casts(): array
    {
        return [
            'tested_on'     => 'date',
            'next_due_date' => 'date',
        ];
    }

    /**
     * Test records are part of the compliance history, so they can only be added.
     * Mistakes are corrected by recording a new test (US-13).
     */
    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Test records cannot be changed.');
        });

        static::deleting(function () {
            throw new LogicException('Test records cannot be deleted.');
        });
    }

    public function appliance(): BelongsTo
    {
        return $this->belongsTo(Appliance::class);
    }

    public function testCategory(): BelongsTo
    {
        return $this->belongsTo(TestCategory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}