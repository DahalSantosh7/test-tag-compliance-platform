<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appliance extends Model
{
    // Allowed values for the drop-down lists (FR-11, FR-12)
    public const EQUIPMENT_TYPES = [
        'Appliance',
        'Extension lead',
        'Power board',
        'Portable RCD',
        'Fixed RCD',
        'Three-phase equipment',
    ];

    public const INSULATION_CLASSES = ['Class I', 'Class II'];

    protected $fillable = [
        'site_id',
        'environment_id',
        'tag_number',
        'description',
        'location',
        'equipment_type',
        'insulation_class',
        'service_status',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function environment(): BelongsTo
    {
        return $this->belongsTo(Environment::class);
    }

    
    //All tests recorded for this appliance.
    public function testRecords(): HasMany
    {
        return $this->hasMany(TestRecord::class);
    }
}
