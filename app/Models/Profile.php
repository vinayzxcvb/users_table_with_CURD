<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    
    protected $table = 'profiles';

    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'gender',
        'dob',
        'bio',
        'address',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}