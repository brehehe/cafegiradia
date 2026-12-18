<?php

namespace App\Http\Livewire\Superadmin\Voucher;

use App\Imports\VoucherImport;
use App\Models\User;
use App\Models\Voucher as ModelsVoucher;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Voucher extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $password, $voucher, $tipe = 1, $data_id;

    public $login, $plan, $validity, $expired, $bandwidth, $price, $sellerfee, $type, $created;
    public $sortField ='id';
    public $sortAsc = true;
    public $perPage = 10, $search, $member_id = 0;
    public $file;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
        } else {
            return abort(404);
        }
    }

    public function clear()
    {
        $this->reset(['data_id', 'login', 'password', 'tipe', 'voucher', 'data_id']);
    }

    public function simpan()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new VoucherImport, $this->file);

    }

    protected $messages = [
        'login.required' => 'Harap Beri Username',
        'voucher.required' => 'Harap Beri Voucher',
        'password.required' => 'Harap Beri Password !',
        'file.required' => 'Upload File !',
        'file.mimes' => 'Ekstension hanya xlsx,xls !',
    ];

    public function submit()
    {
        $this->validate([
            'password' => 'required',
            'login' => 'required',
        ]);

        if ($this->tipe == '1') {
            ModelsVoucher::updateOrCreate(
                [
                    'id' => $this->data_id,
                ],
                [
                    'login' => $this->login,
                    'password' => $this->password,
                    'tipe' => 1,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );
        } elseif ($this->tipe == '2') {
            ModelsVoucher::updateOrCreate(
                [
                    'id' => $this->data_id,
                ],
                [
                    'login' => $this->login,
                    'password' => $this->password,
                    'tipe' => 2,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );
        }

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Voucher Telah $message !",
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result = ModelsVoucher::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->data_id = $result->id;
        $this->login = $result->login;
        $this->password = $result->password;
        $this->tipe = $result->tipe;
    }

    public function delete($id)
    {
        $data = ModelsVoucher::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Voucher Telah Dihapus !",
        ]);
    }

    public function import()
    {
        # code...
    }

    public function close()
    {
        # code...
        $this->reset('file');
    }

    public function sortBy($field)
    {
        if($this->sortField === $field)
        {
            $this->sortAsc = ! $this->sortAsc;
        } else {
            $this->sortAsc = true;
        }

        $this->sortField = $field;
    }

    public function render()
    {
        return view(
            'livewire.superadmin.voucher.voucher',
            [
                'detail' => ModelsVoucher::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->paginate($this->perPage),
                'detail_a' => ModelsVoucher::when($this->member_id, function ($query) {
                    $query->where('akun_id', $this->member_id);
                })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->paginate($this->perPage),
                'user' => User::get(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
