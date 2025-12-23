<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = [
        'full_name', 'gender', 'age', 'phone', 'national_id', 'id_image', 'email', 'address', 'emergency_contact', 'emergency_tel', 'salary', 'is_sale', 'start_date'
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
