<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
        protected $table = 'equipments';
    protected $fillable = [
        'name',
        'type',
        'ip_address',
        'location',
        'description',
        'status',
    ];

    public function backups(): HasMany
    {
        return $this->hasMany(Backup::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
