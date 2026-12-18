<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function menu()
    {
        return $this->belongsTo('App\Models\Menu');
    }

    public function submenu()
    {
        return $this->belongsTo('App\Models\Submenu');
    }

    public function DetailRecipe()
    {
        return $this->hasMany('App\Models\DetailRecipe');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            $user->DetailRecipe()->delete();
        });
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->orWhereHas('menu', function ($query) use ($term) {
                $query->where('nama_menu', 'like', $term);
            });
        });
    }
}
