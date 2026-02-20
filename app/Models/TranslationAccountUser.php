<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranslationAccountUser extends Model
{
    protected $table = 'translation_account_users';

    protected $fillable = ['account_id', 'user_id', 'role'];

    public const ROLE_ADMIN = 'admin';
    public const ROLE_EDITOR = 'editor';
    public const ROLE_REVIEW = 'review';

    public static function validRoles(): array
    {
        return [self::ROLE_ADMIN, self::ROLE_EDITOR, self::ROLE_REVIEW];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(TranslationAccount::class, 'account_id', 'id_account');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function canEdit(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_EDITOR]);
    }
}
