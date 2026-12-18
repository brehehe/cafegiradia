<?php

namespace App\Http\Livewire\Main\Contact;

use App\Models\Category;
use App\Models\Configuration;
use App\Models\Contact as ModelsContact;
use App\Models\DetailTopping;
use App\Models\Menu;
use App\Models\Store;
use App\Models\Tax;
use App\Models\Time;
use App\Models\Topping;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;
use Validator;

class Contact extends Component
{
    public $type, $category_id;
    public $name, $email, $subject, $message;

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

    protected $messages = [
        'email.required' => 'Harap Isi Email',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'email.without_spaces' => 'Tidak Boleh Ada Spasi',
        'name.required' => 'Harap Isi Nama',
        'subject.required' => 'Harap Isi Subject',
        'message.required' => 'Harap Isi Pesan',
    ];

    public function updated($name)
    {
        Validator::extend('without_spaces', function ($attr, $value) {
            return preg_match('/^\S*$/u', $value);
        });

        $this->validateOnly($name, [
            'email' => 'required|email|without_spaces',
            'name' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);
    }

    public function submit()
    {
        ModelsContact::create(
            [
                'email' => $this->email,
                'name' => $this->name,
                'subject' => $this->subject,
                'message' => $this->message,
                'akun_id' => $this->type,
            ],
        );

        $this->reset('name', 'email', 'subject', 'message');

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Pesan Berhasil Dikirim !",
        ]);

    }

    public function render()
    {
        return view('livewire.main.contact.contact',
            [
                'cart' => Menu::where('akun_id', session()->get('type'))
                    ->where('delete', '1')
                    ->take(6)->get(),
                'menu' => Menu::where('akun_id', session()->get('type'))
                    ->when($this->category_id, function ($query) {
                        return $query->where('category_id', $this->category_id);
                    })
                    ->where('delete', '1')
                    ->
                get(),
                'kategori' => Category::where('akun_id', session()->get('type'))->orderBy('id', 'asc')->get(),
                'waktu' => Time::where('akun_id', session()->get('type'))->get(),
                'transaksi' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'sum' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id'),
                'count' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'tax' => Tax::where('akun_id', session()->get('type'))->first(),
                'konfig' => Configuration::where('akun_id', session()->get('type'))->first(),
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
