<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = ['login','email','phone','last_name','first_name','middle_name','password','role'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['password' => 'hashed'];

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isManager(): bool { return $this->role === 'manager'; }
    public function isStaff(): bool { return in_array($this->role, ['admin','manager']); }
    public function getFullNameAttribute(): string { return trim("{$this->last_name} {$this->first_name} {$this->middle_name}"); }
    public function orders() { return $this->hasMany(Order::class); }
}