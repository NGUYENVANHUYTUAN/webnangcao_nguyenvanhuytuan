<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'T_category';
    protected $fillable = ['name'];

    public function restaurants()
    {
        return $this->hasMany(Restaurant::class, 'category_id');
    }
}
