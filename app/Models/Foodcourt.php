<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foodcourt extends Model
{
    protected $fillable = [
        'name',
        'location',
        'address',
        'banner_image',
        'description',
        'open_time',
        'close_time',
        'total_tables',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'total_tables' => 'integer',
    ];

    public function merchants()
    {
        return $this->hasMany(Merchant::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function owners()
    {
        return $this->hasMany(User::class)->where('role', 'owner');
    }
}
