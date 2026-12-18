<?php

namespace App\Http\Livewire\Main\Main;

use App\Models\Category;
use App\Models\Configuration;
use App\Models\DetailTopping;
use App\Models\Menu;
use App\Models\Store;
use App\Models\Submenu;
use App\Models\Tax;
use App\Models\Time;
use App\Models\Topping;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;

class Index extends Component
{
    public $data_id, $nama_menu, $harga_jual, $harga_beli, $stok, $transaksi_id, $jumlah = 1, $type, $category_id = 0, $search;
    protected $listeners = ['pembelianUpdate' => '$refresh'];
    public $cek, $menus_id, $submenus_id, $total, $selectTopping = [], $catatan, $topping;

    public function mount($type)
    {
        $this->type = $type;
        $data = User::where('akun_id', $this->type)->first();

        if (empty($data)) {
            return abort(404);
        } else {
            session()->put('type', $data->akun_id);
            if (session()->has('rand')) {

            } else {
                session()->put('rand', Str::random(9));
            }
        }
    }

    public function Submenu_id($menu_id, $submenu_id)
    {
        $this->menus_id = $menu_id;
        $this->submenus_id = $submenu_id;
    }

    public function updatedSelectTopping()
    {
        $total = 0;
        $detail = DetailTopping::where('akun_id', $this->type)
            ->get();
        foreach ($this->selectTopping as $value) {
            foreach ($detail->where('id', $value) as $result) {
                $total += $result->harga_topping;
            }
        }
        $this->total = $total ?? 0;
    }

    public function close_menu()
    {
        $this->reset(['cek', 'selectTopping', 'menus_id', 'submenus_id', 'catatan', 'transaksi_id', 'jumlah', 'total']);
    }

    public function cek($id)
    {
        $this->cek = Menu::where('akun_id', session()->get('type'))->where('delete', 1)->find($id);
        $cek = Menu::where('akun_id', session()->get('type'))->where('delete', 1)->find($id);
        $detail = Submenu::where('akun_id', session()->get('type'))->where('menu_id', $cek->id)->where('opsi_variant', $cek->opsi_variant)->first();
        $this->topping = json_decode($cek->topping_id);
        if ($detail->opsi_variant == 0) {
            $this->menus_id = $cek->id;
            $this->submenus_id = $detail->id;
        } elseif ($detail->opsi_variant == 1) {
            $this->menus_id = $cek->id;
            $this->submenus_id = $detail->id;
        }

    }

    public function tambah()
    {
        $this->validate(
            [
                'jumlah' => 'required|numeric',
            ]
        );

        $harga = Submenu::where('akun_id', $this->type)
            ->where('menu_id', $this->menus_id)
            ->where('id', $this->submenus_id)
            ->first();

        if ($harga->avg_cost_ingridients) {
            $this->hpp = $harga->avg_cost_ingridients;
        } else {
            $this->hpp = $harga->avg_cost;
        }

        Transaction::create([
            'menu_id' => $this->menus_id,
            'submenu_id' => $this->submenus_id,
            'jumlah' => $this->jumlah,
            'total' => ($this->total + $harga->harga) * $this->jumlah,
            'hpp' => $this->hpp * $this->jumlah,
            'selectTopping' => json_encode($this->selectTopping),
            'catatan' => $this->catatan,
            'rand' => session()->get('rand'),
            'akun_id' => $this->type,
        ]);

        $this->reset(['transaksi_id', 'menus_id', 'submenus_id', 'jumlah', 'total', 'jumlah', 'selectTopping', 'catatan']);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Transaksi Telah Berhasil !",
        ]);

        $this->emit('pembelianUpdated');
        $this->emit('Popup');

    }

    public function category($id)
    {
        $this->category_id = $id;
    }

    public function view($id)
    {
        $this->data_id = $id;
    }

    public function addToCart($id, $angka)
    {
        $data = Menu::where('akun_id', $this->type)->find($id);
        $this->data_id = $data->id;
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;

        $transaksi = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->where('menu_id', $id)->first();
        if (!empty($transaksi)) {
            $this->transaksi_id = $transaksi->id;
            $this->jumlah = $transaksi->jumlah;
            $this->rand = $transaksi->rand;
        } elseif (empty($transaksi)) {
            $this->jumlah = '0';
        }

        $total = $angka + $this->jumlah;

        if ($this->stok == '0') {
            # code...
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Stok $this->nama_menu Telah Habis !",
            ]);
        } else {
            if ($this->stok >= $this->jumlah) {
                Transaction::updateOrCreate(
                    [
                        'id' => $this->transaksi_id,
                        'menu_id' => $this->data_id,
                        'akun_id' => $this->type,
                        'rand' => session()->get('rand'),
                    ],
                    [
                        'jumlah' => $total,
                        'total' => $total * $this->harga_jual,
                        'hpp' => $total * $this->harga_beli,
                        'menu_id' => $this->data_id,
                        'rand' => session()->get('rand'),
                    ]
                );
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'success',
                    'message' => "Berhasil Memilih $this->nama_menu !",
                ]);

            } else {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Telah Melebihi Stok !",
                ]);
            }

            $this->emit('pembelianUpdated');
        }
    }

    public function delete($id)
    {
        $data = Transaction::where('akun_id', session()->get('type'))->find($id);
        if (!empty($data)) {
            $data->delete();
        }

        $this->emit('pembelianUpdated');
    }

    public function increment()
    {
        $this->jumlah++;
    }

    public function decrement()
    {
        if ($this->jumlah <= 1) {
            # code...
        } else {
            $this->jumlah--;
        }
    }

    public function render()
    {
        return view(
            'livewire.main.main.index',
            [
                'cart' => Menu::where('akun_id', session()->get('type'))
                    ->where('delete', '1')
                    ->take(6)->get(),
                'menu' => Menu::where('akun_id', session()->get('type'))
                    ->where('delete', '1')
                    ->when($this->category_id, function ($query) {
                        return $query->where('category_id', $this->category_id);
                    })->
                    get(),
                'kategori' => Category::where('akun_id', session()->get('type'))->orderBy('id', 'asc')->get(),
                'waktu' => Time::where('akun_id', session()->get('type'))->get(),
                'konfig' => Configuration::where('akun_id', session()->get('type'))->first(),
                'toko' => Store::where('akun_id', session()->get('type'))->first(),
                'transaksi' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'sum' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id'),
                'count' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'tax' => Tax::where('akun_id', session()->get('type'))->first(),
                'submenu' => Submenu::where('akun_id', session()->get('type'))
                    ->get(),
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
