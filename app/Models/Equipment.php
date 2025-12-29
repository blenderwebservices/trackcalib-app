<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'model',
        'serial_number',
        'location',
        'notes',
    ];

    public function calibrationJobs(): HasMany
    {
        return $this->hasMany(CalibrationJob::class);
    }
}
