<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detailmenu extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('tanggal', 'like', '%' . $query . '%')
            ->orWhere('jumlah', 'like', '%' . $query . '%')
            ->orWhere('tipe', 'like', '%' . $query . '%')
            ->orWhere('harga_beli', 'like', '%' . $query . '%')
            ->orWhere('keterangan', 'like', '%' . $query . '%')
            ->orWhere('deskripsi', 'like', '%' . $query . '%')
            ;
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('tanggal', 'like',$term)
            ->orWhere('jumlah', 'like',$term)
            ->orWhere('tipe', 'like',$term)
            ->orWhere('harga_beli', 'like',$term)
            ->orWhere('keterangan', 'like',$term)
            ->orWhere('deskripsi', 'like',$term);
        });
    }

    public function menu()
    {
        return $this->belongsTo('App\Models\Menu');
    }
}
