<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Budget extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'amount','category_id','user_id', 'start_date', 'end_date'];
    public function category()
{
    return $this->belongsTo(Category::class);
}
}
