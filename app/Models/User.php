<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
// use Illuminate\Notifications\Notifiable; // aktifkan kalau perlu
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory; //, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'email',
        'password',
        'full_name',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'email_verified_at' => 'datetime', // aman walau tidak ada di skema
    ];

    // Auto-hash kalau input bukan hash
    public function setPasswordAttribute($value): void
    {
        if (!empty($value) && !str_starts_with((string) $value, '$2y$')) {
            $this->attributes['password'] = Hash::make($value);
        } else {
            $this->attributes['password'] = $value;
        }
    }

    /** Files yang diupload user ini */
    public function uploadedFiles(): HasMany
    {
        return $this->hasMany(File::class, 'uploaded_by');
    }
}
