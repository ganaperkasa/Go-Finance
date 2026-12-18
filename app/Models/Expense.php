<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes;

    protected $fillable = ['transaction_date', 'category_id', 'description', 'amount', 'work_session_id', 'notes'];

    protected $casts = ['transaction_date' => 'date', 'amount' => 'integer'];

    public function category() { return $this->belongsTo(Category::class); }
    public function workSession() { return $this->belongsTo(WorkSession::class); }
}
