<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Backup extends Model
{
    public const TYPES = [
        'full' => 'Complète',
        'incremental' => 'Incrémentale',
    ];

    public const STATUTS = [
        'pending' => ['En attente', 'text-bg-secondary'],
        'running' => ['En cours', 'text-bg-primary'],
        'success' => ['Réussie', 'text-bg-success'],
        'failed' => ['Échouée', 'text-bg-danger'],
    ];

    protected $fillable = [
        'equipment_id', 'user_id', 'name', 'type', 'status',
        'file_path', 'started_at', 'finished_at', 'notes',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(BackupHistory::class);
    }
}