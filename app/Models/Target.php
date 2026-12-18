<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    protected $fillable = ['period_type', 'period_start', 'target_amount'];

    protected $casts = ['period_start' => 'date', 'target_amount' => 'integer'];
}
