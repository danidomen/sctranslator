<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is global admin (can edit translation_records).
     */
    public function isGlobalAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Translation accounts this user has access to.
     */
    public function translationAccounts()
    {
        return $this->belongsToMany(
            TranslationAccount::class,
            'translation_account_users',
            'user_id',      // foreignPivotKey: columna pivot que referencia a User
            'account_id',   // relatedPivotKey: columna pivot que referencia a TranslationAccount
            'id',
            'id_account'
        )
            ->withPivot('role')
            ->withTimestamps();
    }
}
