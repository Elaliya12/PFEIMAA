<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relations
    public function admin()
    {
        return $this->hasOne(Administrateur::class, 'user_id');
    }

    public function student()
    {
        return $this->hasOne(Etudiant::class, 'user_id');
    }

    public function supervisor()
    {
        return $this->hasOne(Encadrant::class, 'user_id');
    }

    // Méthodes pour vérifier les rôles
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function isSupervisor()
    {
        return $this->role === 'supervisor';
    }
}