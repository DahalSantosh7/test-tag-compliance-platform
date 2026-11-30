<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    protected $fillable = [
        'client_id',
        'name',
        'address',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    
    //The client this site belongs to.
     
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    
    // Appliances registered at this site.
     
    public function appliances(): HasMany
    {
        return $this->hasMany(Appliance::class);
    }
}