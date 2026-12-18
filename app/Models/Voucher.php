<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'akun_id', 'akun_id');
    }

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('login', 'like', '%' . $query . '%')
            ->orWhere('password', 'like', '%' . $query . '%')
            ->orWhere('plan', 'like', '%' . $query . '%')
            ->orWhere('validity', 'like', '%' . $query . '%')
            ->orWhere('expired', 'like', '%' . $query . '%')
            ->orWhere('bandwidth', 'like', '%' . $query . '%')
            ->orWhere('free', 'like', '%' . $query . '%')
            ->orWhere('type', 'like', '%' . $query . '%')
            ->orWhere('tipe', 'like', '%' . $query . '%')
            ->orWhere('sellerfee', 'like', '%' . $query . '%')
        ;
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('login', 'like', $term)
                ->orWhere('password', 'like', $term)
                ->orWhere('plan', 'like', $term)
                ->orWhere('validity', 'like', $term)
                ->orWhere('expired', 'like', $term)
                ->orWhere('bandwidth', 'like', $term)
                ->orWhere('free', 'like', $term)
                ->orWhere('type', 'like', $term)
                ->orWhere('tipe', 'like', $term)
                ->orWhere('sellerfee', 'like', $term);
        });
    }
}
