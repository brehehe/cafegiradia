<?php

namespace App\Http\Livewire\Main\Menu;

use App\Models\Category;
use App\Models\DetailTopping;
use App\Models\Menu as ModelsMenu;
use App\Models\Store;
use App\Models\Tax;
use App\Models\Topping;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Menu extends Component
{
    use WithPagination;

    public $search, $perPage = 10;
    public $sort, $rand;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']], $listeners = ['pembelianUpdate' => '$refresh'];

    public $data_id, $nama_menu, $transaksi_id, $harga_jual, $stok, $voucher_id;

    public $kurang, $tambah, $category_id = 0;

    public $nominal = 0, $discount_id, $tax_id = 0, $menu_id;

    public $name_diskon, $jumlah_diskon, $type_diskon = 1, $nama_pembeli, $table_id = 0, $email, $harga_beli, $hpp;

    public $akun_id;

    public $min;
    public $max;

    public function mount($type)
    {
        $this->type = $type;
        $this->min = 10;
        $this->max = 100000;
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

    public function addToCart($id, $angka)
    {
        $data = ModelsMenu::where('akun_id', $this->type)
                    ->where('delete','1')
        ->find($id);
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

        if ($this->stok > $this->jumlah) {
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

    public function render()
    {
        if ($this->sort == 'asc') {
            $menu = ModelsMenu::with('category')
                ->when($this->category_id, function ($query) {
                    $query->where('category_id', $this->category_id);
                })
                    ->where('delete','1')

                ->search(trim($this->search))
                ->where('akun_id', session()->get('type'))
                ->orderBy('harga_jual', $this->sort)
                ->paginate(6);
        } elseif ($this->sort == 'desc') {
            $menu = ModelsMenu::with('category')
                ->when($this->category_id, function ($query) {
                    $query->where('category_id', $this->category_id);
                })
                    ->where('delete','1')

                ->search(trim($this->search))
                ->where('akun_id', session()->get('type'))
                ->orderBy('harga_jual', $this->sort)
                ->paginate(6);
        } else {
            $menu = ModelsMenu::with('category')
                ->when($this->category_id, function ($query) {
                    $query->where('category_id', $this->category_id);
                })
                    ->where('delete','1')

                ->search(trim($this->search))
                ->where('akun_id', session()->get('type'))
                ->paginate(6);
        }

        return view('livewire.main.menu.menu',
            [
                'kategori' => Category::where('akun_id', session()->get('type'))->orderBy('id', 'asc')->get(),
                'menu' => $menu,
                'transaksi' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'sum' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id'),
                'count' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'tax' => Tax::where('akun_id', session()->get('type'))->first(),
                'toko' => Store::where('akun_id', session()->get('type'))->first(),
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
