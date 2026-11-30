<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntervalRule extends Model
{
    protected $fillable = [
    'test_category_id',
    'environment_id',
    'client_id',
    'site_id',
    'interval_months',
    ];
}
