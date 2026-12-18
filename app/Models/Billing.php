<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('tanggal', 'like', '%' . $query . '%')
            ->orWhere('tanggal1', 'like', '%' . $query . '%')
            ->orWhere('jam', 'like', '%' . $query . '%')
            ->orWhere('kategori', 'like', '%' . $query . '%')
            ->orWhere('nominal', 'like', '%' . $query . '%')
            ->orWhere('hpp', 'like', '%' . $query . '%')
            ->orWhere('catatan', 'like', '%' . $query . '%')
            ->orWhere('nama_pembeli', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%')
            ->orWhere('waktu', 'like', '%' . $query . '%');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('tanggal', 'like',$term)
            ->orWhere('tanggal1', 'like',$term)
            ->orWhere('jam', 'like',$term)
            ->orWhere('kategori', 'like',$term)
            ->orWhere('nominal', 'like',$term)
            ->orWhere('hpp', 'like',$term)
            ->orWhere('catatan', 'like',$term)
            ->orWhere('nama_pembeli', 'like',$term)
            ->orWhere('email', 'like',$term)
            ->orWhere('waktu', 'like',$term);
        });
    }

    public function discount()
    {
        return $this->belongsTo('App\Models\Discount');
    }

    public function table()
    {
        return $this->belongsTo('App\Models\Table');
    }

    public function voucher()
    {
        return $this->belongsTo('App\Models\Voucher');
    }

    public function tax()
    {
        return $this->belongsTo('App\Models\Tax');
    }

    public function customer()
    {
        return $this->belongsTo('App\Models\Customer');
    }
}
