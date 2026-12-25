<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupHistory extends Model
{
    protected $fillable = ['backup_id', 'user_id', 'action', 'details'];

    protected static function booted(): void {
        static::created(function (BackupHistory $h) {
            if (in_array($h->action, ['Réussite', 'Échec'])) {
                Notification::create([
                    'user_id' => $h->user_id,
                    'title' => $h->action === 'Réussite' ? 'Sauvegarde réussie' : 'Sauvegarde échouée',
                    'message' => $h->backup->name.' : '.$h->details,
                ]);
            }
        });
    }
    public function backup() { return $this->belongsTo(Backup::class); }
    public function user() { return $this->belongsTo(User::class); }
}