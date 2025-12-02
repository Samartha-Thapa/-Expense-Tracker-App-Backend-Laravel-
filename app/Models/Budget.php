<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Budget extends Model
{
    protected $fillable = ['user_id', 'category_id', 'limit', 'spent', 'start_date', 'end_date', 'active'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function transactions() {
        return $this->hasMany(Transaction::class, 'category_id', 'category_id')
                ->where('type', 'expense')
                ->where('user_id', Auth::id());
    }
}
