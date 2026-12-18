<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredients extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function unit()
    {
        return $this->belongsTo('App\Models\Unit');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'akun_id', 'akun_id');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('ingredients_name', 'like', $term)
                ->orWhere('nama_kategori', 'like', $term)
                ->orWhereHas('unit', function ($query) use ($term) {
                    $query->where('name_unit', 'like', $term)
                        ->orWhere('satuan', 'like', $term);
                });
        });
    }

}
