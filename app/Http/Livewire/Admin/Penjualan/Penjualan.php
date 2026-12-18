<?php

namespace App\Http\Livewire\Admin\Penjualan;

use App\Models\Billing;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Detailbilling;
use App\Models\Detailmenu;
use App\Models\Discount;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Tax;
use App\Models\Transaction;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Penjualan extends Component
{
    use WithPagination;

    public $search, $perPage = 10;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $data_id, $nama_menu, $transaksi_id, $harga_jual, $stok, $voucher_id;

    public $kurang, $tambah, $category_id = 0;

    public $nominal = 0, $discount_id, $tax_id = 0, $menu_id;
    public $name_diskon, $jumlah_diskon, $type_diskon = 1, $nama_pembeli, $table_id = 0, $email, $harga_beli, $hpp, $no_hp;

    public $akun_id, $aktif, $tax;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $tax = Tax::where('akun_id', auth()->user()->akun_id)->first();
            if ($tax) {
                $this->aktif = $tax->aktif;
                $this->tax = $tax->jumlah ?? '0';
            }
        }
    }

    public function kurang($kurang, $id)
    {
        $this->kurang = $kurang;
        $data = Menu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($id);
        $this->data_id = $data->id;
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;

        $transaksi = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->where('menu_id', $id)->first();
        if (!empty($transaksi)) {
            $this->transaksi_id = $transaksi->id;
            $this->jumlah = $transaksi->jumlah;
        } elseif (empty($transaksi)) {
            $this->jumlah = '0';
        }

        $total = $this->jumlah - $this->kurang;

        if ($this->jumlah <= 0) {
            $data = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->find($this->transaksi_id);
            if (!empty($data)) {
                $data->delete();
            }
        } elseif ($this->jumlah > 0) {
            Transaction::updateOrCreate(
                [
                    'id' => $this->transaksi_id,
                    'menu_id' => $this->data_id,
                    'akun_id' => auth()->user()->akun_id,
                    'user_id' => auth()->user()->user_id,
                ],
                [
                    'jumlah' => $total,
                    'total' => $total * $this->harga_jual,
                    'hpp' => $total * $this->harga_beli,
                    'menu_id' => $this->data_id,
                    'user_id' => auth()->user()->user_id,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );
        }

        $this->reset('kurang');
    }

    public function tambah($tambah, $id)
    {
        $this->tambah = $tambah;
        $data = Menu::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->data_id = $data->id;
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;

        $transaksi = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->where('menu_id', $id)->first();
        if (!empty($transaksi)) {
            $this->transaksi_id = $transaksi->id;
            $this->jumlah = $transaksi->jumlah;
        } elseif (empty($transaksi)) {
            $this->jumlah = '0';
        }

        $total = $this->tambah + $this->jumlah;

        if ($this->stok == '0') {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Stok $this->nama_menu Telah Habis !",
            ]);
        } else {
            if ($this->stok > $this->jumlah) {
                Transaction::updateOrCreate(
                    [
                        'id' => $this->transaksi_id,
                        'menu_id' => $this->data_id,
                        'akun_id' => auth()->user()->akun_id,
                        'user_id' => auth()->user()->user_id,
                    ],
                    [
                        'jumlah' => $total,
                        'total' => $total * $this->harga_jual,
                        'hpp' => $total * $this->harga_beli,
                        'menu_id' => $this->data_id,
                        'user_id' => auth()->user()->user_id,
                        'akun_id' => auth()->user()->akun_id,
                    ]
                );
            } else {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Yang Anda Masukan Telah Melebihi Stok !",
                ]);
            }

            $this->reset('tambah');
        }
    }

    public function delete($id)
    {
        $data = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->find($id);
        if (!empty($data)) {
            $data->delete();
        }
    }

    public function bayar()
    {
        if (empty($this->table_id) && empty($this->nama_pembeli) && empty($this->email)) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Input Salah Satu Dari Nama Pembeli, Email, Meja!",
            ]);
        } else {
            $voucher = Voucher::where('akun_id', auth()->user()->akun_id)->where('tipe', '1')->pluck('id');
            if (!$voucher->isEmpty()) {
                $this->voucher_id = $voucher->random(1)->first();
            }

            $tax_id = Tax::where('akun_id', auth()->user()->akun_id)->first();
            $this->validate([
                'table_id' => $this->table_id ? 'required' : 'nullable',
                'email' => !$this->email ? 'required' : 'required|email',
                'nama_pembeli' => $this->nama_pembeli ? 'required' : 'required',
                'no_hp' => !$this->no_hp ? 'required' : 'required|numeric',
            ]);

            $sum = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->sum('total');
            $hpp = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->sum('hpp');
            $discount1 = Discount::where('akun_id', auth()->user()->akun_id)->find($this->discount_id);

            if (!empty($tax_id)) {
                if ($tax_id->aktif == 1) {
                    if ($discount1) {
                        if ($discount1->tipe == 1) {
                            $sum1 = $sum - ($discount1->jumlah / 100) * $sum;
                            $sum2 = $sum1 * ($tax_id->jumlah / 100) + $sum1;
                        } elseif ($discount1->tipe == 2) {
                            $sum1 = $sum - $discount1->jumlah;
                            $sum2 = $sum1 * ($tax_id->jumlah / 100) + $sum1;
                        }
                    } else {
                        $sum2 = $sum + ($tax_id->jumlah / 100) * $sum;
                    }
                } elseif ($tax_id->aktif == 0) {
                    if ($discount1) {
                        if ($discount1->tipe == 1) {
                            $sum2 = $sum - ($discount1->jumlah / 100) * $sum;
                        } elseif ($discount1->tipe == 2) {
                            $sum2 = $sum - $discount1->jumlah;
                        }
                    } else {
                        $sum2 = $sum;
                    }
                }
            }

            $customer = Customer::where('nama_pembeli', $this->nama_pembeli)->where('no_hp', $this->no_hp)->where('email', $this->email)->where('akun_id', auth()->user()->akun_id)->first();
            if ($customer) {
                $this->customer_id = $customer->id;
            }

            $cus = Customer::updateOrCreate(
                [
                    'id' => $this->customer_id,
                ],
                [
                    'nama_pembeli' => $this->nama_pembeli,
                    'email' => $this->email,
                    'no_hp' => $this->no_hp,
                    'table_id' => $this->table_id,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );

            $billing = Billing::create([
                'new' => '0',
                'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                'kategori' => 'Penjualan',
                'nominal' => $sum2,
                'hpp' => $hpp,
                'catatan' => rand(000, 999) . date('dmY'),
                'nama_pembeli' => $this->nama_pembeli,
                'email' => $this->email,
                'no_hp' => $this->no_hp,
                'table_id' => $this->table_id,
                'discount' => $discount1->jumlah ?? null,
                'tipe' => $discount1->tipe ?? null,
                'kode' => $discount1->kode ?? null,
                'tax' => $this->tax,
                'aktif' => $this->aktif,
                'bayar' => $this->nominal,
                'kembalian' => $this->nominal - $sum2,
                'akun_id' => auth()->user()->akun_id,
                'user_id' => auth()->user()->user_id,
                'customer_id' => $cus->id,
                'label' => 'kasir',
                'tanggal1' => date('Y-m-d'),
                'waktu' => date('H:i'),
                'jam' => date('H'),
                'tahun' => Date('Y'),
                'bulan' => date('m'),
                'hari' => date('d'),
                'keuntungan' => $sum2 - $hpp,
                'penghasilan' => $sum2,
                'voucher_id' => $this->voucher_id,
                'rand' => session()->get('rand'),
            ]);

            $transaksi = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->get();
            foreach ($transaksi as $key) {
                $this->transaksi_id = $key->id;
                $this->jumlah = $key->jumlah;
                $this->total = $key->total;
                $this->hpp = $key->hpp;
                $this->menu_id = $key->menu_id;

                $data = Menu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->find($this->menu_id);
                $this->data_id = $data->id;
                $this->nama_menu = $data->nama_menu;
                $this->harga_jual = $data->harga_jual;
                $this->harga_beli = $data->harga_beli;
                $this->stok = $data->stok;

                $menu = Menu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->get();

                foreach ($menu->where('id', $this->menu_id) as $value) {
                    $value->stok = $this->stok - $this->jumlah;
                    $value->save();
                }

                Detailmenu::create(
                    [
                        'jumlah' => $this->jumlah,
                        'kurang' => $this->jumlah,
                        'total' => $this->stok - $this->jumlah,
                        'tipe' => '2',
                        'keterangan' => '(web) pengurangan transaksi',
                        'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                        'akun_id' => auth()->user()->akun_id,
                        'deskripsi' => 'Transaksi Penjualan',
                        'menu_id' => $this->menu_id,
                        'tanggal1' => date('Y-m-d'),
                        'tahun' => Date('Y'),
                        'bulan' => date('m'),
                        'hari' => date('d'),
                    ]
                );

                $sum = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->sum('total');
                Detailbilling::Create(
                    [
                        'jumlah' => $this->jumlah,
                        'total' => $this->total,
                        'hpp' => $this->hpp,
                        'tanggal' => date('Y-m-d'),
                        'menu_id' => $this->menu_id,
                        'billing_id' => $billing->id,
                        'akun_id' => auth()->user()->akun_id,
                    ]
                );

                Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->delete();
            }

            $voucher = Voucher::find($this->voucher_id);
            if (!empty($voucher)) {
                $voucher->tipe = '2';
                $voucher->save();
            }

            $this->reset('table_id', 'nominal', 'email', 'nama_pembeli', 'discount_id', 'voucher_id');
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Transaksi Telah Berhasil !",
            ]);

            $this->emit('pembelianUpdated');
        }
    }

    public function hapus()
    {

        $transaksi = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->get();
        foreach ($transaksi as $key) {
            Transaction::where('id', $key->id)->delete();
        }
    }

    public function addToCart($id, $angka)
    {
        $data = Menu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($id);
        $this->data_id = $data->id;
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;

        $transaksi = Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->where('menu_id', $id)->first();
        if (!empty($transaksi)) {
            $this->transaksi_id = $transaksi->id;
            $this->jumlah = $transaksi->jumlah;
        } elseif (empty($transaksi)) {
            $this->jumlah = '0';
        }

        $total = $angka + $this->jumlah;

        if ($this->stok == '0') {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Stok $this->nama_menu Telah Habis !",
            ]);
        } else {
            if ($this->stok > $this->jumlah) {
                Transaction::updateOrCreate(
                    [
                        'id' => $this->transaksi_id,
                        'menu_id' => $this->data_id,
                        'user_id' => auth()->user()->user_id,
                        'akun_id' => auth()->user()->akun_id,
                    ],
                    [
                        'jumlah' => $total,
                        'total' => $total * $this->harga_jual,
                        'hpp' => $total * $this->harga_beli,
                        'menu_id' => $this->data_id,
                        'user_id' => auth()->user()->user_id,
                        'akun_id' => auth()->user()->akun_id,
                    ]
                );
            } else {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Yang Anda Masukan Telah Melebihi Stok !",
                ]);
            }
        }
    }

    public function modal()
    {
        # code...
    }

    public function clear()
    {
        $this->reset(['discount_id', 'name_diskon', 'jumlah_diskon', 'type_diskon', 'data_id']);
    }

    public function close()
    {
        $this->clear();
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
        'no_hp.required' => 'Harap Isi Nomor Hp !',
        'no_hp.numeric' => 'Harap isi Dengan Angka !',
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

    public function render()
    {
        return view(
            'livewire.admin.penjualan.penjualan',
            [
                'menu' => Menu::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->select('menus.id as id_menu', 'menus.*')
                    ->orderBy('menus.id', 'desc')
                    ->where('delete', '1')
                    ->where('menus.akun_id', auth()->user()->akun_id)
                    ->paginate(5),
                'pembayaran' => Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->get(),
                'pembayaran1' => Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->first(),
                'sum' => Transaction::where('akun_id', auth()->user()->akun_id)->where('user_id', auth()->user()->user_id)->sum('total'),
                'kategori1' => Category::where('akun_id', auth()->user()->akun_id)->find($this->category_id),
                'kategori' => Category::where('akun_id', auth()->user()->akun_id)->get(),
                'diskon' => Discount::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'diskon_menu' => Discount::
                    orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'meja' => Table::
                    orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'diskon1' => Discount::where('akun_id', auth()->user()->akun_id)->find($this->discount_id),
                'billing' => Billing::select(DB::raw('akun_id as year'), DB::raw('count(akun_id) as total'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
