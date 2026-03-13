<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = ['name','email','password','role','is_active','avatar','last_login_at','last_login_ip'];
    protected $hidden   = ['password','remember_token'];
    protected function casts(): array {
        return ['email_verified_at'=>'datetime','last_login_at'=>'datetime','password'=>'hashed','is_active'=>'boolean'];
    }
    public function isAdmin(): bool { return in_array($this->role, ['admin','superadmin','analyst']); }
    public function isEtudiant(): bool { return $this->role === 'etudiant'; }
    public function etudiant() { return $this->hasOne(Etudiant::class); }
    public function scans() { return $this->hasMany(Scan::class); }
}
