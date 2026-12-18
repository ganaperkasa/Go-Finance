<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Income extends Model
{
    use SoftDeletes;

    public const SERVICES = ['GoRide', 'GoFood', 'GoSend', 'GoMart'];
    public const BONUS = 'Bonus/Insentif';
    public const TYPES = ['ORDER' => 'Per order', 'DAILY_SUMMARY' => 'Rekap harian', 'BONUS' => 'Bonus/Insentif'];

    protected $fillable = ['transaction_date', 'income_type', 'service_type', 'description', 'amount', 'order_count', 'work_session_id', 'notes'];

    protected $casts = ['transaction_date' => 'date', 'amount' => 'integer', 'order_count' => 'integer'];

    public function workSession() { return $this->belongsTo(WorkSession::class); }
}
