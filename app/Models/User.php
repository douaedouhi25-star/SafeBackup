<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function backups() { return $this->hasMany(Backup::class); }
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function notifications() { return $this->hasMany(Notification::class); }
    public function backupHistories() { return $this->hasMany(BackupHistory::class); }
}
