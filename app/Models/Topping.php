<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topping extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function detail()
    {
        return $this->hasMany('App\Models\DetailTopping');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            $user->detail()->delete();
        });
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('nama_topping', 'like', $term)
            ->orWhereHas('detail', function ($query) use ($term) {
                $query->where('harga_topping', 'like', $term)
                    ->orWhere('isi_topping', 'like', $term);
            });;
        });

    }
}
