<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkSession extends Model
{
    protected $fillable = ['session_date', 'start_time', 'end_time', 'notes', 'status'];

    protected $casts = ['session_date' => 'date'];

    public static function choices()
    {
        return static::orderByDesc('session_date')->orderByDesc('id')->limit(30)->get();
    }

    public function incomes() { return $this->hasMany(Income::class); }
    public function expenses() { return $this->hasMany(Expense::class); }
}
