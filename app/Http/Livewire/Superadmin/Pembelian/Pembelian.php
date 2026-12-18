<?php

namespace App\Http\Livewire\Superadmin\Pembelian;

use App\Models\Buy;
use App\Models\Category;
use App\Models\Detailbuy;
use App\Models\Detailmenu;
use App\Models\Discount;
use App\Models\Menu;
use App\Models\Supplier;
use App\Models\Table;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Pembelian extends Component
{
    use WithPagination;

    public $search, $perPage = 10;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $data_id, $nama_menu, $transaksi_id, $harga_jual, $stok, $voucher_id;

    public $kurang, $tambah, $category_id = 0;

    public $nominal = 0, $discount_id, $tax_id = 0, $menu_id;

    public $name_diskon, $jumlah_diskon, $type_diskon = 1, $nama_pembeli, $table_id = 0, $harga_beli1, $harga_beli2, $harga_beli, $hpp;

    public $email, $nama_lengkap, $alamat, $no_hp, $supplier_id, $jumlah, $tipe, $item_id;

    public $sortField = 'id',$sortField_sub = 'id';
    public $sortAsc = true, $sortAsc_sub = true;

    public function delete($id)
    {
        $data = Buy::where('akun_id', auth()->user()->akun_id)->find($id);
        if (!empty($data)) {
            $data->delete();
        }
        $this->reset('jumlah', 'harga_beli', 'data_id', 'menu_id', 'harga_jual', 'jumlah', 'harga_beli1', 'harga_beli2');
    }

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {

        } else {
            return abort(404);
        }
    }

    public function bayar()
    {
        $sum = Buy::where('akun_id', auth()->user()->akun_id)->sum('total');
        $hpp = Buy::where('akun_id', auth()->user()->akun_id)->sum('hpp');
        $discount1 = Discount::where('akun_id', auth()->user()->akun_id)->find($this->discount_id);
        $sum1 = $sum * ($this->tax_id / 100) + $sum;

        if (empty($discount1)) {
            $billing = Detailbuy::create([
                'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                'kategori' => 'Pembelian',
                'nominal' => $sum1,
                'hpp' => $hpp,
                'catatan' => rand(000, 999) . date('dmY'),
                'supplier_id' => $this->supplier_id,
                'discount_id' => $this->discount_id,
                'tax_id' => $this->tax_id,
                'bayar' => $this->nominal,
                'kembalian' => $this->nominal - $sum1,
                'akun_id' => auth()->user()->akun_id,
                'label' => 'kasir',
                'tanggal1' => date('Y-m-d'),
                'tahun' => Date('Y'),
                'bulan' => date('m'),
                'hari' => date('d'),
                'keuntungan' => $sum1 - $hpp,
                'pengeluran' => $sum1,
                'voucher_id' => $this->voucher_id,
            ]);

            $transaksi = Buy::where('akun_id', auth()->user()->akun_id)->get();
            foreach ($transaksi as $key) {
                $this->transaksi_id = $key->id;
                $this->jumlah = $key->jumlah;
                $this->total = $key->total;
                $this->harga_beli = $key->harga_beli;
                $this->harga_beli1 = $key->harga_beli1;
                $this->hpp = $key->hpp;
                $this->menu_id = $key->menu_id;

                $data = Menu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->find($this->menu_id);
                $this->data_id = $data->id;
                $this->nama_menu = $data->nama_menu;
                $this->harga_jual = $data->harga_jual;
                $this->stok = $data->stok;

                $menu = Menu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->get();

                foreach ($menu->where('id', $this->menu_id) as $value) {
                    $value->stok = $this->stok + $this->jumlah;
                    $value->save();
                }
                $message1 = $this->transaksi_id ? 'Diperbarui' : 'Ditambahkan';

                Detailmenu::create(
                    [
                        'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                        'jumlah' => $this->jumlah,
                        'masuk' => $this->jumlah,
                        'total' => $this->stok + $this->jumlah,
                        'tipe' => '1',
                        'harga_beli' => $this->harga_beli,
                        'keterangan' => '(web) Ditambahkan Pembelian Barang',
                        'deskripsi' => 'Pembelian Barang',
                        'menu_id' => $this->data_id,
                        'akun_id' => auth()->user()->akun_id,
                        'tanggal1' => date('Y-m-d'),
                        'tahun' => Date('Y'),
                        'bulan' => date('m'),
                        'hari' => date('d'),
                        'pengeluran' => $this->harga_beli * $this->jumlah,
                        'supplier_id' => $this->supplier_id,
                        'discount_id' => $this->discount_id,
                        'detailbuy_id' => $billing->id,
                        'tax_id' => $this->tax_id,
                    ]
                );

                Buy::where('akun_id', auth()->user()->akun_id)->delete();
            }

            $this->reset('table_id', 'nominal', 'supplier_id', 'discount_id', 'voucher_id');
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Transaksi Telah Berhasil !",
            ]);
        } elseif (!empty($discount1)) {
            $sum2 = $sum - ($discount1->jumlah / 100) * $sum;
            $sum3 = $sum2 * ($this->tax_id / 100) + $sum2;

            $billing = Detailbuy::create([
                'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                'kategori' => 'Pembelian',
                'nominal' => $sum3,
                'hpp' => $hpp,
                'catatan' => rand(000, 999) . date('dmY'),
                'supplier_id' => $this->supplier_id,
                'discount_id' => $this->discount_id,
                'tax_id' => $this->tax_id,
                'bayar' => $this->nominal,
                'kembalian' => $this->nominal - $sum3,
                'akun_id' => auth()->user()->akun_id,
                'label' => 'kasir',
                'tanggal1' => date('Y-m-d'),
                'tahun' => Date('Y'),
                'bulan' => date('m'),
                'hari' => date('d'),
                'keuntungan' => $sum3 - $hpp,
                'pengeluaran' => $sum3,
                'voucher_id' => $this->voucher_id,
            ]);

            $transaksi = Buy::where('akun_id', auth()->user()->akun_id)->get();
            foreach ($transaksi as $key) {
                $this->transaksi_id = $key->id;
                $this->jumlah = $key->jumlah;
                $this->total = $key->total;
                $this->harga_beli = $key->harga_beli;
                $this->harga_beli1 = $key->harga_beli1;
                $this->hpp = $key->hpp;
                $this->menu_id = $key->menu_id;

                $data = Menu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->find($this->menu_id);
                $this->data_id = $data->id;
                $this->nama_menu = $data->nama_menu;
                $this->harga_jual = $data->harga_jual;
                $this->stok = $data->stok;

                $menu = Menu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->get();

                foreach ($menu->where('id', $this->menu_id) as $value) {
                    $value->stok = $this->stok + $this->jumlah;
                    $value->save();
                }
                $message1 = $this->transaksi_id ? 'Diperbarui' : 'Ditambahkan';

                Detailmenu::create(
                    [
                        'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                        'jumlah' => $this->jumlah,
                        'masuk' => $this->jumlah,
                        'total' => $this->stok + $this->jumlah,
                        'tipe' => '1',
                        'harga_beli' => $this->harga_beli,
                        'keterangan' => '(web) Ditambahkan Pembelian Barang',
                        'deskripsi' => 'Pembelian Barang',
                        'menu_id' => $this->data_id,
                        'akun_id' => auth()->user()->akun_id,
                        'tanggal1' => date('Y-m-d'),
                        'tahun' => Date('Y'),
                        'bulan' => date('m'),
                        'hari' => date('d'),
                        'pengeluran' => $this->harga_beli * $this->jumlah,
                        'supplier_id' => $this->supplier_id,
                        'discount_id' => $this->discount_id,
                        'detailbuy_id' => $billing->id,
                        'tax_id' => $this->tax_id,
                    ]
                );

                Buy::where('akun_id', auth()->user()->akun_id)->delete();
            }

            $this->reset('table_id', 'nominal', 'supplier_id', 'sum', 'total', 'discount_id', 'voucher_id');
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Transaksi Telah Berhasil !",
            ]);
        }

        $this->emit('pembelianUpdated');
    }

    public function edit($id, $menu_id, $tipe)
    {
        $this->data_id = $id;
        $this->menu_id = $menu_id;
        $this->tipe = $tipe;

        $menu = Menu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($menu_id);

        if ($menu) {
            $this->nama_menu = $menu->nama_menu;
            $this->stok = $menu->stok;
            $this->harga_beli2 = $menu->harga_beli;
        }

        $data = Buy::where('id', $id)->where('akun_id', auth()->user()->akun_id)->where('menu_id', $menu_id)->first();

        if ($data) {
            $this->jumlah = $data->jumlah;
            $this->total = $data->total;
            $this->hpp = $data->hpp;
            $this->harga_beli = $data->harga_beli;
            $this->harga_beli1 = $data->harga_beli;
        }
    }

    public function submit_buy($id, $menu_id)
    {
        $this->reset('jumlah', 'harga_beli', 'data_id', 'menu_id', 'harga_jual', 'jumlah', 'harga_beli1', 'harga_beli2');

        $this->data_id = $id;
        $this->menu_id = $menu_id;

        $menu = Menu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($menu_id);

        if ($menu) {
            $this->nama_menu = $menu->nama_menu;
            $this->stok = $menu->stok;
            $this->harga_beli2 = $menu->harga_beli;
        }

        $data = Buy::where('id', $id)->where('akun_id', auth()->user()->akun_id)->where('menu_id', $menu_id)->first();

        if ($data) {
            $this->jumlah = $data->jumlah;
            $this->total = $data->total;
            $this->hpp = $data->hpp;
            $this->harga_beli = $data->harga_beli;
            $this->harga_beli1 = $data->harga_beli;
        }

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Rubah Berhasil!",
        ]);
    }

    public function edit_menu($id, $tipe)
    {
        $this->menu_id = $id;
        $this->tipe = $tipe;

        $menu = Menu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($this->menu_id);

        if ($menu) {
            $this->nama_menu = $menu->nama_menu;
            $this->stok = $menu->stok;
            $this->harga_beli2 = $menu->harga_beli;
        }

        $data = Buy::where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->menu_id)->first();

        if ($data) {
            $this->data_id = $data->id;
            $this->jumlah = $data->jumlah;
            $this->total = $data->total;
            $this->hpp = $data->hpp;
        }
    }

    public function updatedHargabeli()
    {
        if ($this->tipe == 2) {
            $buy = Buy::find($this->data_id);
            if ($buy) {
                $buy->total = '0';
                $buy->hpp = '0';
                $buy->save();
            }
            if (is_numeric($this->harga_beli)) {
                Buy::updateOrCreate([
                    'id' => $this->data_id,
                    'menu_id' => $this->menu_id,
                    'akun_id' => auth()->user()->akun_id,
                ], [
                    'harga_beli' => $this->harga_beli,
                    'harga_beli1' => $this->harga_beli,
                    'jumlah' => $this->jumlah,
                    'hpp' => $this->jumlah * $this->harga_beli2,
                    'total' => $this->jumlah * $this->harga_beli,
                ]);
            }
        }
    }

    public function updatedJumlah()
    {
        if ($this->tipe == '1') {
            $buy = Buy::find($this->data_id);
            if ($buy) {
                $buy->total = '0';
                $buy->hpp = '0';
                $buy->save();
            }

            if (is_numeric($this->jumlah)) {
                Buy::updateOrCreate([
                    'id' => $this->data_id,
                    'menu_id' => $this->menu_id,
                    'akun_id' => auth()->user()->akun_id,
                ], [
                    'harga_beli' => $this->harga_beli2,
                    'harga_beli1' => null,
                    'jumlah' => $this->jumlah,
                    'hpp' => $this->jumlah * $this->harga_beli2,
                    'total' => $this->jumlah * $this->harga_beli,
                ]);
            }
        } elseif ($this->tipe == '2') {
            $buy = Buy::find($this->data_id);
            if ($buy) {
                $buy->total = '0';
                $buy->hpp = '0';
                $buy->save();
            }

            if (is_numeric($this->jumlah)) {
                $billing = Buy::updateOrCreate([
                    'id' => $this->data_id,
                    'menu_id' => $this->menu_id,
                    'akun_id' => auth()->user()->akun_id,
                ], [
                    'harga_beli' => $this->harga_beli,
                    'harga_beli1' => $this->harga_beli,
                    'jumlah' => $this->jumlah,
                    'hpp' => $this->jumlah * $this->harga_beli2,
                    'total' => $this->jumlah * $this->harga_beli,
                ]);
            }
        }
    }

    public function hapus()
    {

        $transaksi = Buy::where('akun_id', auth()->user()->akun_id)->get();
        foreach ($transaksi as $key) {
            Buy::where('id', $key->id)->delete();
        }

        $this->reset('jumlah', 'harga_beli', 'data_id', 'menu_id', 'harga_jual', 'jumlah', 'harga_beli1', 'harga_beli2');
    }

    public function addToCart($id, $angka, $harga_beli)
    {
        $this->harga_beli = $harga_beli;
        $this->item_id = $id;

        $data = Menu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($this->item_id);
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->stok = $data->stok;

        $transaksi = Buy::where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->item_id)->first();
        if (!empty($transaksi)) {
            $this->transaksi_id = $transaksi->id;
            $this->jumlah = $transaksi->jumlah;
        }

        $total = $this->jumlah + $angka;

        if (empty($transaksi)) {

            Buy::updateOrCreate(
                [
                    'menu_id' => $data->id,
                    'akun_id' => auth()->user()->akun_id,
                ],
                [
                    'jumlah' => 1,
                    'total' => 1 * $this->harga_beli,
                    'hpp' => 1 * $this->harga_beli,
                    'harga_beli' => $this->harga_beli,
                    'harga_beli1' => null,
                    'menu_id' => $data->id,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );
        } else {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Silahkan Klik Tanda Plus Jika Ingin Menambahkan Jumlah Qty !",
            ]);
        }

        $this->reset('data_id', 'transaksi_id', 'harga_beli', 'harga_jual', 'stok');
    }

    public function clear()
    {
        $this->reset(['discount_id', 'name_diskon', 'jumlah_diskon', 'type_diskon', 'data_id']);
    }

    public function close()
    {
        $this->clear();
        $this->reset('email', 'nama_lengkap', 'alamat', 'no_hp', 'supplier_id', 'jumlah', 'harga_beli', 'data_id', 'menu_id', 'harga_jual', 'jumlah', 'harga_beli1', 'harga_beli2');
    }

    protected $messages = [
        'name_diskon.required' => 'Harap Beri Nama Diskon !',
        'nama_pembeli.required' => 'Harap Beri Nama Pembeli !',
        'name_diskon.required' => 'Harap Beri Nama Diskon !',
        'jumlah_diskon.required' => 'Harap Beri Jumlah !',
        'jumlah_diskon.numeric' => 'Harap Beri Angka !',
        'jumlah_diskon.min' => 'Harap Beri Min 1 !',
        'jumlah_diskon.max' => 'Harap Beri Max 100 !',
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'table_id.required' => 'Harap Pilih Meja !',
        'nama_lengkap.required' => 'Harap Beri Nama Lengkap',
        'alamat.required' => 'Harap Beri Alamat',
        'no_hp.required' => 'Harap Beri Nomor Hp',
        'no_hp.numeric' => 'Harap Isi Dengan Angka',
    ];

    public function submit_diskon()
    {
        $this->validate([
            'jumlah_diskon' => $this->type_diskon == '1' ? 'required|min:1|max:100|numeric' : 'required|numeric',
            'name_diskon' => 'required',
        ]);

        Discount::updateOrCreate(
            [
                'id' => $this->discount_id,
            ],
            [
                'nama_diskon' => $this->name_diskon,
                'jumlah' => $this->jumlah_diskon,
                'tipe' => $this->type_diskon,
                'akun_id' => auth()->user()->akun_id,
            ]
        );

        $message = $this->discount_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Diskon Telah $message !",
        ]);

        $this->reset('name_diskon', 'jumlah_diskon', 'type_diskon');
    }

    public function edit_diskon($id)
    {
        $result = Discount::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->discount_id = $result->id;
        $this->name_diskon = $result->nama_diskon;
        $this->jumlah_diskon = $result->jumlah;
        $this->type_diskon = $result->tipe;
    }

    public function delete_diskon($id)
    {
        if ($id) {
            $data = Discount::where('akun_id', auth()->user()->akun_id)->find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Diskon Telah Dihapus !",
            ]);
        }
    }

    public function supplier()
    {
    }

    public function submit_supplier()
    {
        $this->validate([
            'email' => 'required|email',
            'nama_lengkap' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required|numeric',
        ]);

        Supplier::updateOrCreate(
            [
                'id' => $this->supplier_id,
            ],
            [
                'email' => $this->email,
                'nama_lengkap' => $this->nama_lengkap,
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'akun_id' => auth()->user()->akun_id,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Supplier Telah $message !",
        ]);

        $this->reset('email', 'nama_lengkap', 'alamat', 'no_hp', 'supplier_id');
    }

    public function edit_supplier($id)
    {
        $result = Supplier::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->supplier_id = $result->id;
        $this->email = $result->email;
        $this->nama_lengkap = $result->nama_lengkap;
        $this->alamat = $result->alamat;
        $this->no_hp = $result->no_hp;
    }

    public function delete_supplier($id)
    {
        $data = Supplier::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Supplier Telah Dihapus !",
        ]);
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
        }

        $this->sortField = $field;
    }

    public function sortBy_sub($field_sub)
    {
        if ($this->sortField_sub === $field_sub) {
            $this->sortAsc_sub = !$this->sortAsc_sub;
        } else {
            $this->sortAsc_sub = true;
        }

        $this->sortField_sub = $field_sub;
    }

    public function render()
    {
        return view(
            'livewire.superadmin.pembelian.pembelian',
            [
                'menu' => Menu::with('category')
                    ->when($this->category_id, function ($query) {
                        $query->where('nama_kategori', $this->category_id);
                    })
                    ->search(trim($this->search))
                    ->select('menus.id as id_menu', 'menus.*')
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->paginate('5'),
                'pembayaran' => Buy::where('akun_id', auth()->user()->akun_id)->get(),
                'pembayaran1' => Buy::where('akun_id', auth()->user()->akun_id)->first(),
                'sum' => Buy::where('akun_id', auth()->user()->akun_id)->sum('total'),
                'kategori1' => Category::where('akun_id', auth()->user()->akun_id)->find($this->category_id),
                'kategori' => Category::where('akun_id', auth()->user()->akun_id)->get(),
                'diskon' => Discount::search($this->search)
                    ->orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'diskon1' => Discount::
                    orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'diskon1' => Discount::where('akun_id', auth()->user()->akun_id)->find($this->discount_id),
                'supplier' => Supplier::search($this->search)
                    ->orderBy($this->sortField_sub, $this->sortAsc_sub ? 'asc' : 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'supplier1' => Supplier::orderBy('id', 'desc')->where('akun_id', auth()->user()->akun_id)
                    ->get(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
