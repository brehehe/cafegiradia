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
use Livewire\WithPagination;

class Detail extends Component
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

    public function addToCart($id, $angka)
    {
        $data = Menu::where('akun_id', session()->get('type'))
        ->where('delete','1')
        ->find($id);
        $this->data_id = $data->id;
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;

        $transaksi = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->where('menu_id', $id)->first();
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
                    'akun_id' => session()->get('type'),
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

    public function render()
    {
        if ($this->sort == 'asc') {
            $menu = Menu::search($this->search)
                ->when($this->category_id, function ($query) {
                    return $query->where('slug', $this->category_id);
                })
                    ->where('delete','1')
                ->where('akun_id', session()->get('type'))
                ->orderBy('harga_jual', $this->sort)
                ->paginate(6);
        } elseif ($this->sort == 'desc') {
            $menu = Menu::search($this->search)
                ->when($this->category_id, function ($query) {
                    return $query->where('slug', $this->category_id);
                })
                    ->where('delete','1')
                ->where('akun_id', session()->get('type'))
                ->orderBy('harga_jual', $this->sort)
                ->paginate(6);
        } else {
            $menu = Menu::search($this->search)
                ->when($this->category_id, function ($query) {
                    return $query->where('slug', $this->category_id);
                })
                    ->where('delete','1')
                ->where('akun_id', session()->get('type'))
                ->paginate(6);
        }

        return view('livewire.main.menu.detail',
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
        );
    }
}
