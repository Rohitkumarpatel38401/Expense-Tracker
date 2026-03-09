<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [

        'user_id',
        'category_id',
        'amount',
        'note',
        'date',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
        
}
