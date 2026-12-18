<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('email', 'like', '%' . $query . '%')
            ->orWhere('nama_lengkap', 'like', '%' . $query . '%')
            ->orWhere('alamat', 'like', '%' . $query . '%')
            ->orWhere('no_hp', 'like', '%' . $query . '%')
        ;
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'akun_id', 'akun_id');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('email', 'like', $term)
                ->orWhere('nama_lengkap', 'like', $term)
                ->orWhere('alamat', 'like', $term)
                ->orWhere('no_hp', 'like', $term);
        });
    }
}
