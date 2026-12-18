<?php

namespace App\Http\Livewire\Superadmin\Contact;

use App\Models\Contact as ModelsContact;
use Livewire\Component;
use Livewire\WithPagination;

class Contact extends Component
{
    use WithPagination;
    public $search, $perPage;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $data_id;

    public function view($data_id)
    {
        $this->data_id = $data_id;
    }

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            # code...
        } else {
            return abort(404);
        }
    }

    public function delete($id)
    {
        $data = ModelsContact::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kontak Kami Telah Dihapus !",
        ]);
    }

    public function close()
    {
        $this->reset('data_id');
    }

    public function render()
    {
        return view('livewire.superadmin.contact.contact',
            [
                'contact' => ModelsContact::search($this->search)->where('akun_id', auth()->user()->akun_id)->paginate($this->perPage),
                'pesan'   => ModelsContact::where('akun_id', auth()->user()->akun_id)->find($this->data_id),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
