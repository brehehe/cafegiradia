<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\Category;
use Livewire\Component;

class Search extends Component
{
    public $category_id = 0;

    public function render()
    {
        return view('livewire.main.components.search',
        [
            'kategori' => Category::where('akun_id', session()->get('type'))->get(),
        ]
    );
    }
}
