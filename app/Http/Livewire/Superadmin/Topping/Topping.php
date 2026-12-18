<?php

namespace App\Http\Livewire\Superadmin\Topping;

use App\Models\DetailTopping;
use App\Models\Menu;
use App\Models\Topping as ModelsTopping;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Topping extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $type, $edit;
    public $perPage = 10, $search;
    public $inputs = [];
    public $i = 1, $nama_topping, $isi_topping, $harga;
    public $topping_id, $top_id, $detail_id;

    public function add($i)
    {
        $i = $i + 1;
        $this->i = $i;
        array_push($this->inputs, $i);
    }

    public function remove($i)
    {
        unset($this->inputs[$i]);
    }

    public function mount($type)
    {
        if (Auth::user()->role == 'super_admin') {
            $this->type = $type;
            if (is_numeric($this->type)) {
                $cek = ModelsTopping::where('akun_id', Auth::user()->akun_id)->find($this->type);
                $this->nama_topping = $cek->nama_topping;
                $this->topping_id = $cek->id;
            }
        } else {
            return abort(404);
        }
    }

    public function update_topping()
    {
        $this->validate([
            'isi_topping' => 'required',
            'harga_topping' => 'required',
        ]);

        DetailTopping::find($this->detail_id)->update([
            'isi_topping' => $this->isi_topping,
            'harga_topping' => $this->harga_topping,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Detail Topping Telah Diedit !",
        ]);

    }

    public function submit_topping($id)
    {
        $this->validate([
            'isi_topping.0' => 'required',
            'isi_topping.*' => 'required',
            'harga.0' => 'required',
            'harga.*' => 'required',
        ]);

        foreach ($this->isi_topping as $key => $value) {
            DetailTopping::create(
                [
                    'isi_topping' => $this->isi_topping[$key],
                    'harga_topping' => $this->harga[$key] ?? '0'[$key],
                    'akun_id' => Auth::user()->akun_id,
                    'topping_id' => $id,
                ]
            );
        }

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Detail Topping Berhasil Ditambahkan!",
        ]);

        $this->reset(['inputs', 'i', 'harga', 'isi_topping', 'harga']);

    }

    public function delete_varian($id)
    {
        if (is_numeric($this->type)) {
            $detail = DetailTopping::where('akun_id', Auth::user()->akun_id)->where('topping_id', $this->type)->count();
            if ($detail == 1) {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Topping Tidak Boleh Kosong !",
                ]);
            } else {
                $data = DetailTopping::where('akun_id', auth()->user()->akun_id)->find($id);
                if ($data) {
                    $data->delete();
                }

                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'success',
                    'message' => "Detail Telah Dihapus !",
                ]);
            }
        }
    }

    public function edit_topping($id)
    {
        $this->edit = $id;

        $data = DetailTopping::find($id);
        $this->detail_id = $data['id'];
        $this->isi_topping = $data['isi_topping'];
        $this->harga_topping = $data['harga_topping'];
    }

    public function submit()
    {
        if ($this->type == 'tambah') {
            $this->validate([
                'nama_topping' => 'required',
                'isi_topping.0' => 'required',
                'isi_topping.*' => 'required',
                'harga.0' => 'required',
                'harga.*' => 'required',
            ]);

            $topping = ModelsTopping::updateOrCreate([
                'id' => $this->topping_id,
                'akun_id' => Auth::user()->akun_id,
            ], [
                'nama_topping' => $this->nama_topping,
            ]);

            foreach ($this->isi_topping as $key => $value) {
                DetailTopping::create(
                    [
                        'isi_topping' => $this->isi_topping[$key],
                        'harga_topping' => $this->harga[$key] ?? '0'[$key],
                        'topping_id' => $topping->id,
                        'akun_id' => Auth::user()->akun_id,
                    ]
                );
            }

            $message = $this->topping_id ? 'Diperbarui' : 'Ditambahkan';

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Topping Telah $message !",
            ]);

            $this->clear();
            $this->changemount('data');
        } elseif (is_numeric($this->type)) {
            $this->validate([
                'nama_topping' => 'required',
            ]);

            $topping = ModelsTopping::updateOrCreate([
                'id' => $this->topping_id,
                'akun_id' => Auth::user()->akun_id,
            ], [
                'nama_topping' => $this->nama_topping,
            ]);

            $message = $this->topping_id ? 'Diperbarui' : 'Ditambahkan';

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Topping Telah $message !",
            ]);

            $this->clear();
            $this->changemount($this->type);
        }
    }

    public function delete($id)
    {
        $cek_menu = Menu::where('akun_id', Auth::user()->akun_id)->get();
        foreach ($cek_menu as $item) {
            $json_arr = json_decode($item->topping_id, true);

// get array index to delete
            $arr_index = array();
            foreach ($json_arr as $key => $value) {
                if ($value == $id) {
                    $arr_index[] = $key;
                }
            }

            foreach ($arr_index as $i) {
                unset($json_arr[$i]);
            }

            $json_arr = array_values($json_arr);

            $item->topping_id = json_encode($json_arr);
            $item->save();
        }
        $cek = ModelsTopping::where('akun_id', Auth::user()->akun_id)->find($id);
        if ($cek) {
            $cek->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Topping Telah Dihapus !",
            ]);
        }

    }

    public function clear()
    {
        $this->reset(['topping_id', 'nama_topping', 'isi_topping', 'harga']);
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function close($id)
    {
        $this->reset(['top_id']);
    }

    public function topping($id)
    {
        $this->top_id = $id;
    }

    public function render()
    {
        return view('livewire.superadmin.topping.topping',
            [
                'topping' => ModelsTopping::search(trim($this->search))->where('akun_id', Auth::user()->akun_id)->paginate($this->perPage),
                'detail' => DetailTopping::where('akun_id', Auth::user()->akun_id)->get(),
            ])
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
