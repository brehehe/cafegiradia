<?php

namespace App\Http\Livewire\Main\Checkout;

use App\Models\Billing;
use App\Models\Customer;
use App\Models\Detailbilling;
use App\Models\Detailmenu;
use App\Models\DetailRecipe;
use App\Models\DetailTopping;
use App\Models\Discount;
use App\Models\Ingredients;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\Submenu;
use App\Models\Table;
use App\Models\Tax;
use App\Models\Topping;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;

class Checkout extends Component
{
    public $data_id, $nama_menu, $transaksi_id, $harga_jual, $stok, $voucher_id;

    public $kurang, $tambah, $category_id = 0;

    public $nominal = 0, $discount_id, $tax_id = 0, $menu_id;

    public $name_diskon, $jumlah_diskon, $type_diskon = 1, $nama_pembeli, $table_id = 0, $email, $harga_beli, $hpp, $voucher;

    public $akun_id, $rand, $no_hp, $customer_id, $catatan, $selectTopping;

    protected $messages = [
        'nama_pembeli.required' => 'Harap Beri Nama Pembeli !',
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'no_hp.numeric' => 'Harap Isi Dengan Angka',
        'no_hp.required' => 'Harap Isi Nomer Hp',
        'table_id.required' => 'Harap Pilih Meja !',
        'voucher.required' => 'Harap Isi Klaim Voucher !',
    ];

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

    public function cekVoucher()
    {
        if (empty($this->voucher)) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Harap Isi Voucher!",
            ]);
        } else {
            $discount = Discount::where('akun_id', $this->type)->where('kode', $this->voucher)->first();

            if ($discount) {
                $this->discount_id = $discount->id;

                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'success',
                    'message' => "Berhasil Klaim Voucher    ",
                ]);
            } else {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Voucher Tidak Ditemukan!",
                ]);
            }
        }
    }

    public function submit()
    {
        if (empty($this->table_id) && empty($this->nama_pembeli) && empty($this->email) && empty($this->no_hp)) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Input Salah Satu Dari Nama Pembeli, Email, No Hp, Meja!",
            ]);
        } else {

            $voucher = Voucher::where('akun_id', $this->type)->where('tipe', '1')->pluck('id');
            if (!$voucher->isEmpty()) {
                $this->voucher_id = $voucher->random(1)->first();
            }

            $tax_id = Tax::where('akun_id', $this->type)->first();
            $this->validate([
                'table_id' => $this->table_id ? 'required' : 'nullable',
                'email' => !$this->email ? 'required' : 'required|email',
                'nama_pembeli' => $this->nama_pembeli ? 'required' : 'required',
                'no_hp' => !$this->no_hp ? 'required' : 'required|numeric',
            ]);

            $sum = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->sum('total');
            $hpp = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->sum('hpp');
            $discount1 = Discount::where('akun_id', $this->type)->find($this->discount_id);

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

            $customer = Customer::where('nama_pembeli', $this->nama_pembeli)->where('no_hp', $this->no_hp)->where('email', $this->email)->where('akun_id', $this->type)->first();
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
                    'akun_id' => $this->type,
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
                'tax' => $tax_id->jumlah,
                'aktif' => $tax_id->aktif,
                'bayar' => $this->nominal,
                'kembalian' => $this->nominal - $sum2,
                'akun_id' => $this->type,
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

            $transaksi = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->get();
            foreach ($transaksi as $key) {
                $this->transaksi_id = $key->id;
                $this->jumlah = $key->jumlah;
                $this->total = $key->total;
                $this->hpp = $key->hpp;
                $this->selectTopping = json_decode($key->selectTopping);
                $this->menu_id = $key->menu_id;
                $this->submenu_id = $key->submenu_id;

                $data = Menu::where('akun_id', $this->type)
                    ->where('delete', '1')
                    ->find($this->menu_id);
                $submenu = Submenu::where('akun_id', $this->type)
                    ->where('menu_id', $this->menu_id)
                    ->where('opsi_variant', $data->opsi_variant)
                    ->find($this->submenu_id);
                $this->data_id = $data->id;
                $this->nama_menu = $data->nama_menu;
                $this->harga_jual = $submenu->harga;
                $this->harga_beli = $data->harga_beli;
                $this->stok = $submenu->in_stock;
                $menu = Menu::where('akun_id', $this->type)
                    ->where('delete', '1')
                    ->get();
                if ($submenu->avg_cost_ingridients) {
                    $recipe = Recipe::where('akun_id', $this->type)->where('menu_id', $key->menu_id)->where('submenu_id', $key->submenu_id)->first();
                    $detail = DetailRecipe::where('akun_id', $this->type)->where('recipe_id', $recipe->id)->get();
                    foreach ($detail as $item) {
                        if ($item->raw_ingredients == 1) {
                            $ingredients = Ingredients::Where('akun_id', $this->type)->find($item->ingredients_id);
                            $detail_rec = DetailRecipe::where('akun_id', $this->type)->where('bahan_id', $ingredients->id)->get();
                            foreach ($detail_rec as $row) {
                                $ingredients = Ingredients::Where('akun_id', $this->type)->find($row->ingredients_id);
                                $ingredients->in_stock = $ingredients->in_stock - ($row->qty * $this->jumlah);
                                $ingredients->save();
                            }
                        } else {
                            $ingredients = Ingredients::Where('akun_id', $this->type)->find($item->ingredients_id);
                            $ingredients->in_stock = $ingredients->in_stock - ($item->qty * $this->jumlah);
                            $ingredients->save();
                        }
                    }
                } else {
                    $submenu->in_stock = $submenu->in_stock - $this->jumlah;
                    $submenu->save();
                }

                Detailmenu::create(
                    [
                        'jumlah' => $this->jumlah,
                        'kurang' => $this->jumlah,
                        'total' => $this->stok - $this->jumlah,
                        'tipe' => '2',
                        'keterangan' => '(web) pengurangan transaksi',
                        'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                        'akun_id' => $this->type,
                        'deskripsi' => 'Transaksi Penjualan',
                        'menu_id' => $this->menu_id,
                        'submenu_id' => $this->submenu_id,
                        'tanggal1' => date('Y-m-d'),
                        'tahun' => Date('Y'),
                        'bulan' => date('m'),
                        'hari' => date('d'),
                    ]
                );

                $sum = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->sum('total');
                Detailbilling::Create(
                    [
                        'jumlah' => $this->jumlah,
                        'total' => $this->total,
                        'hpp' => $this->hpp,
                        'tanggal' => date('Y-m-d'),
                        'menu_id' => $this->menu_id,
                        'submenu_id' => $this->submenu_id,
                        'selectTopping' => json_encode($this->selectTopping),
                        'billing_id' => $billing->id,
                        'akun_id' => $this->type,
                    ]
                );

                Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->delete();
            }

            $voucher = Voucher::find($this->voucher_id);
            if (!empty($voucher)) {
                $voucher->tipe = '2';
                $voucher->save();
            }

            $this->reset('table_id', 'nominal', 'email', 'nama_pembeli', 'discount_id', 'no_hp', 'voucher_id', 'customer_id', 'selectTopping');
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Transaksi Telah Berhasil !",
            ]);

            $this->emit('pembelianUpdated');

            $this->redirect('/receipt/'.$this->type);
        }
    }

    public function deleteVoucher()
    {
        $this->reset('voucher', 'discount_id');
    }

    public function delete($id)
    {
        $data = Transaction::where('akun_id', session()->get('type'))->find($id);
        if (!empty($data)) {
            $data->delete();
        }

        $this->emit('pembelianUpdated');
    }

    public function tambah($tambah, $id)
    {
        $this->tambah = $tambah;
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
        } elseif (empty($transaksi)) {
            $this->jumlah = '0';
        }

        $total = $this->tambah + $this->jumlah;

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
        } else {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Yang Anda Masukan Telah Melebihi Stok !",
            ]);
        }

        $this->reset('tambah');
        $this->emit('pembelianUpdated');
    }

    public function delete_get($id)
    {
        $data = Transaction::where('akun_id', session()->get('type'))->find($id);
        if (!empty($data)) {
            $data->delete();
        }

        $this->emit('pembelianUpdated');
    }

    public function kurang($kurang, $id)
    {
        $this->kurang = $kurang;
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
        } elseif (empty($transaksi)) {
            $this->jumlah = '0';
        }

        $total = $this->jumlah - $this->kurang;

        if ($this->jumlah <= 0) {
            $data = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->find($this->transaksi_id);
            if (!empty($data)) {
                $data->delete();
            }
        } elseif ($this->jumlah > 0) {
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
        }

        $this->reset('kurang');
        $this->emit('pembelianUpdated');
    }

    public function render()
    {

        return view('livewire.main.checkout.checkout',
            [
                'billing_get' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'billing' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->first(),
                'total' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'meja' => Table::orderBy('id', 'desc')
                    ->where('akun_id', session()->get('type'))
                    ->get(),
                'tax' => Tax::where('akun_id', session()->get('type'))->first(),
                'meja' => Table::orderBy('id', 'desc')
                    ->where('akun_id', session()->get('type'))
                    ->get(),
                'discount' => Discount::where('akun_id', session()->get('type'))->find($this->discount_id),
                'transaksi' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'sum' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id'),
                'count' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'toppings' => Topping::where('akun_id', session()->get('type'))
                    ->get(),
                'detailtopping' => DetailTopping::where('akun_id', session()->get('type'))
                    ->get(),
            ])
            ->extends('layouts.main.app')
            ->section('content');
    }
}
