<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'qualifier',
        'role',
        'email',
        'password',
        'status',
        'from_registration',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    public function isSuperadmin()
    {
        if($this->role == 'superadmin'){
            return true;
        }
        return false;
    }

    public function isAdmin()
    {
        if($this->role == 'admin'){
            return true;
        }
        return false;
    }

    public function isUser()
    {
        if($this->role == 'user'){
            return true;
        }
        return false;
    }

    // Created by
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by')
            ->select([
                'id',
                'email'
            ])->withTrashed();
    }
}
