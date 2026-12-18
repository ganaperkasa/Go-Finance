<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['type', 'name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeExpense($q) { return $q->where('type', 'EXPENSE'); }
    public function expenses() { return $this->hasMany(Expense::class); }
}
