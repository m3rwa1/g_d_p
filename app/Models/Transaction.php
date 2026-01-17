<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['description', 'amount', 'type', 'pocket_id', 'category_id'];

public function pocket() {
    return $this->belongsTo(Pocket::class);
}
public function category()
{
    return $this->belongsTo(Category::class);
}
}
