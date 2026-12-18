<?php

namespace App\Http\Livewire\Superadmin\Reset;

use App\Models\Billing;
use App\Models\Buy;
use App\Models\Category;
use App\Models\Configuration;
use App\Models\Contact;
use App\Models\Detailbilling;
use App\Models\Detailbuy;
use App\Models\Detailmenu;
use App\Models\Discount;
use App\Models\Menu;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\Table;
use App\Models\Tax;
use App\Models\Time;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use File;
use Illuminate\Support\Str;
use Livewire\Component;

class Reset extends Component
{

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {

        } else {
            return abort(404);
        }
    }

    public function hapus()
    {
        $data = Menu::where('akun_id', auth()->user()->akun_id)->get();
        foreach ($data as $item) {
            File::delete(public_path('storage/' . $item->foto));
            $item->delete();
        }
        $data = Menu::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Billing::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Buy::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Category::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Contact::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Detailbilling::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Detailbuy::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Detailmenu::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Discount::where('akun_id', auth()->user()->akun_id)->delete();
        $store = Store::where('akun_id', auth()->user()->akun_id)->first();
        if ($store->foto) {
            File::delete(public_path('storage/' . $store->foto));
        }
        $store->delete();
        $data = Supplier::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Table::where('akun_id', auth()->user()->akun_id)->delete();
        $tax = Tax::where('akun_id', auth()->user()->akun_id)->first();
        if ($tax->foto) {
            File::delete(public_path('storage/' . $tax->foto));
        }
        $tax->delete();
        $data = Time::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Transaction::where('akun_id', auth()->user()->akun_id)->delete();
        $data = Voucher::where('akun_id', auth()->user()->akun_id)->delete();
        $user = User::where('akun_id', auth()->user()->akun_id)->get();

        foreach ($user as $item) {
            if ($item->role == 'admin') {
                # code...
            } else {
                $item->delete();
            }
        }

        Category::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'slug' => Str::slug('Uncategorized'),
                'nama_kategori' => 'Uncategorized',
                'akun_id' => auth()->user()->akun_id,
            ]
        );

        Tax::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'aktif' => '0',
            ],
        );

        $data = array([
            'buka' => '0',
            'hari' => 'Senin',
            'akun_id' => auth()->user()->akun_id,
        ],
            [
                'buka' => '0',
                'hari' => 'Selasa',
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => 'Rabu',
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => 'Kamis',
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => "Jum'at",
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => 'Sabtu',
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => 'Minggu',
                'akun_id' => auth()->user()->akun_id,
            ]);

        Time::insert($data);

        Configuration::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'foto' => null,
                'alamat' => null,
                'email' => null,
                'no_hp' => null,
                'deskripsi' => null,
                'fax' => null,
            ],
        );

        Store::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'nama_toko' => null,
                'pemilik_toko' => null,
                'alamat' => null,
                'no_hp' => null,
                'deskripsi' => null,
                'province_id' => null,
                'regency_id' => null,
                'district_id' => null,
                'village_id' => null,
                'foto' => null,
            ],
        );

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Berhasil Reset Data !",
        ]);
    }

    public function render()
    {
        return view('livewire.superadmin.reset.reset')
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
