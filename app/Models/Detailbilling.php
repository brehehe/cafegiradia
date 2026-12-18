<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detailbilling extends Model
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

}
