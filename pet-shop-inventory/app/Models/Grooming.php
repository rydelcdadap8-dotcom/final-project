<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grooming extends Model
{
    protected $fillable = ['customer_name', 'service', 'schedule'];

    protected function casts(): array
    {
        return ['schedule' => 'datetime'];
    }
}
