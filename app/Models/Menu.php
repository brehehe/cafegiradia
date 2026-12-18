<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('nama_menu', 'like', '%' . $query . '%');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('id', 'like', $term)
                ->orWhere('nama_menu', 'like', $term)
                ->orWhere('nama_kategori', 'like', $term);
        });

    }

    public function user_1()
    {
        return $this->belongsTo('App\Models\User', 'akun_id', 'akun_id');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function buy()
    {
        return $this->hasOne('App\Models\Buy', 'menu_id');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function supplier()
    {
        return $this->belongsTo('App\Models\Supplier');
    }
}
