<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecipeSave extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function ingredients()
    {
        return $this->belongsTo('App\Models\Ingredients');
    }
}
