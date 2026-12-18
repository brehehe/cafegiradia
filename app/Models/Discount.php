<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('nama_diskon', 'like', '%' . $query . '%')
            ->orWhere('jumlah', 'like', '%' . $query . '%')
            ->orWhere('kode', 'like', '%' . $query . '%')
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
            $query->where('nama_diskon', 'like',$term)
            ->orWhere('jumlah', 'like',$term)
            ->orWhere('kode', 'like',$term);
        });
    }
}
