<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IngredientsCategory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('nama_kategori', 'like', '%' . $query . '%')
            ->orWhere('slug', 'like', '%' . $query . '%');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'akun_id', 'akun_id');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('nama_kategori', 'like', $term)
                ->orWhere('slug', 'like', $term);
        });
    }
}
