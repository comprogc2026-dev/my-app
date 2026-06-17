<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable =[
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'properties',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    // Relationship to users table / User model
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id')
            ->select([
                'id',
                'firstname',
                'lastname',
                'middlename',
                'qualifier',
                'role',
                'email',
                'status',
                'deleted_at'
            ])->withTrashed();
    }

    public function subject_details()
    {
        return $this->belongsTo(User::class, 'subject_id', 'id')
            ->select([
                'id',
                'firstname',
                'lastname',
                'middlename',
                'qualifier',
                'role',
                'email',
                'status',
                'deleted_at'
            ])->withTrashed();
    }

    public function subject()
    {
        return $this->morphTo()->withTrashed(); // Defines polymorphic relationship to the subject of the activity
    }
}
