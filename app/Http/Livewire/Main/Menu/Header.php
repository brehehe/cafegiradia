<?php

namespace App\Http\Livewire\Main\Menu;

use App\Models\Category;
use App\Models\DetailTopping;
use App\Models\Menu;
use App\Models\Store;
use App\Models\Tax;
use App\Models\Topping;
use App\Models\Transaction;
use Livewire\Component;

class Header extends Component
{
    public $search, $perPage = 10;
    public $sort, $rand;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']], $listeners = [
        'pembelianUpdated' => 'updateCartTotal',
        'remove' => 'updateCartTotal',
        'clearCart' => 'updateCartTotal',
    ];

    public $data_id, $nama_menu, $transaksi_id, $harga_jual, $stok, $voucher_id;

    public $kurang, $tambah, $category_id = 0;

    public $nominal = 0, $discount_id, $tax_id = 0, $menu_id;

    public $name_diskon, $jumlah_diskon, $type_diskon = 1, $nama_pembeli, $table_id = 0, $email, $harga_beli, $hpp;

    public $akun_id;

    public $min;
    public $max;

    public $transaksi, $sum, $count, $tax;

    public function delete($id)
    {
        $data = Transaction::where('akun_id', session()->get('type'))->find($id);
        if (!empty($data)) {
            $data->delete();
        }

        $this->emit('pembelianUpdated');
    }

    public function category($id)
    {
        $this->category_id = $id;
    }

    public function mount()
    {
        $this->transaksi = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get();
        $this->sum = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id');
        $this->count = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total');
        $this->tax = Tax::where('akun_id', session()->get('type'))->first();
    }

    public function updateCartTotal()
    {
        $this->transaksi = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get();
        $this->sum = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id');
        $this->count = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total');
        $this->tax = Tax::where('akun_id', session()->get('type'))->first();
    }

    public function render()
    {
        if ($this->sort == 'asc') {
            $menu = Menu::search($this->search)
                    ->when($this->category_id, function ($query) {
                        return $query->where('category_id', $this->category_id);
                    })
                    ->where('delete','1')

                    ->where('akun_id', session()->get('type'))
                    ->orderBy('harga_jual', $this->sort)
                 ->paginate(6);
        } elseif ($this->sort == 'desc') {
            $menu = Menu::search($this->search)
                    ->when($this->category_id, function ($query) {
                        return $query->where('category_id', $this->category_id);
                    })
                    ->where('delete','1')

                    ->where('akun_id', session()->get('type'))
                    ->orderBy('harga_jual', $this->sort)
                 ->paginate(6);
        } else {
            $menu = Menu::search($this->search)
                    ->when($this->category_id, function ($query) {
                        return $query->where('category_id', $this->category_id);
                    })
                    ->where('delete','1')

                    ->where('akun_id', session()->get('type'))
                 ->paginate(6);
        }

        return view('livewire.main.menu.header',
            [
                'kategori' => Category::where('akun_id', session()->get('type'))->orderBy('id', 'asc')->get(),
                'menu' => $menu,
                'transaksi' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'sum' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id'),
                'count' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'tax'     => Tax::where('akun_id', session()->get('type'))->first(),
                'toko'    => Store::where('akun_id', session()->get('type'))->first(),
                'toppings' => Topping::where('akun_id', session()->get('type'))
                    ->get(),
                'detailtopping' => DetailTopping::where('akun_id', session()->get('type'))
                    ->get(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}
