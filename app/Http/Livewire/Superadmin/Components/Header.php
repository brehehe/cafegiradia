<?php

namespace App\Http\Livewire\Superadmin\Components;

use App\Models\Billing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Header extends Component
{
    public $cartTotal = 0, $new;
    public $password, $password_confirmation;
    protected $listeners = [
        'pembelianUpdated' => 'updateCartTotal',
    ];

    public function close()
    {
        $this->reset('password', 'password_confirmation');
    }

    protected $messages = [
        'password.required' => 'Password Tidak Boleh Kosong',
        'password_confirmation.required' => 'Konfirmasi Password Tidak Boleh Kosong',
        'password_confirmation.same' => 'Konfirmasi Kata Sandi harus sesuai dengan Kata Sandi',
    ];

    protected $rules = [
        'password' =>
        [
            'required',
        ],
        'password_confirmation' =>
        [
            'required',
            'same:password',
        ],
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatePassword()
    {
        $this->validate([
            'password' => 'required',
            'password_confirmation' => 'required|same:password',
        ]);

        $user = User::where('akun_id', auth()->user()->akun_id)->find(auth()->user()->id);

        $user->password = Hash::make($this->password);
        $user->save();
        $name = auth()->user()->name;

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Update Password $name Berhasil Dirubah !",
        ]);

        $this->reset('password', 'password_confirmation');
    }

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            $this->cartTotal = Billing::where('akun_id', auth()->user()->akun_id)->count('id');
            $new = Billing::where('akun_id', auth()->user()->akun_id)->where('new', '0')->latest()->first();
            if ($new) {
                $this->new = $new->new;
            }
        } else {
            return abort(404);
        }

    }

    public function foo()
    {
        $new = Billing::where('akun_id', auth()->user()->akun_id)->where('new', '0')->latest()->first();

        if ($new) {
            $this->cartTotal = Billing::where('akun_id', auth()->user()->akun_id)->count('id');
            $new->new = '1';
            $new->save();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Pesanan Baru Terkonfirmasi!",
            ]);

        }

    }

    public function updateCartTotal()
    {
        $this->cartTotal = Billing::where('akun_id', auth()->user()->akun_id)->count('id');
        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Transaksi Telah Berhasil !",
        ]);
    }

    public function render()
    {
        return view(
            'livewire.superadmin.components.header',
            [
                'billing' => Billing::select(DB::raw('akun_id as year'), DB::raw('count(akun_id) as total'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
            ]
        );
    }
}
