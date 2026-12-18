<?php

namespace App\Http\Livewire\Admin\ManajemenStok;

use App\Models\Category;
use App\Models\Detailmenu;
use App\Models\Menu;
use App\Models\Supplier;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ManajemenStok extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;

    public $kategori_id, $data_id, $detail_id;

    public $nama_menu, $foto, $foto_preview, $kode, $category_id, $harga_beli, $harga_jual, $stok = '0', $satuan, $berat = '0', $diskon = '0', $tipe_diskon = '0', $keterangan, $total;

    public $jumlah = 0, $tanggal;
    public $email, $nama_lengkap, $alamat, $no_hp, $supplier_id;

    public $tipe = 1, $type;

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->type = $type;

            if (is_numeric($this->type)) {

                $this->view = $type;
                $result = Menu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->find($type);
                $this->data_id = $result->id;
                $this->nama_menu = $result->nama_menu;
                $this->kode = $result->kode;
                $this->foto_preview = $result->foto;
                $this->category_id = $result->category->nama_kategori ?? '-';
                $this->harga_beli = $result->harga_beli;
                $this->harga_jual = $result->harga_jual;
                $this->stok = $result->stok;
                $this->satuan = $result->satuan;
                $this->berat = $result->berat;
                $this->diskon = $result->diskon;
                $this->tipe_diskon = $result->tipe_diskon;
                $this->keterangan = $result->keterangan;
                $this->tanggal = Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y');

                $detail = Detailmenu::where('menu_id', $type)->first();
                $this->detail_id = $detail->id;
            }
        }
    }

    protected $messages = [
        // Menu
        'jumlah.required' => 'Harap Beri Stok !',
        'jumlah.min' => 'Harap Beri Angka Minimal 1',
        'jumlah.max' => "Harap Beri Angka Makimal Stok",
        'jumlah.numeric' => 'Harap Beri Angka',
    ];

    public function tipe($tipe)
    {
        $this->tipe = $tipe;
        $this->reset('jumlah');
    }

    public function clear()
    {
        $this->reset(['data_id', 'detail_id', 'kategori_id', 'nama_menu', 'kode', 'foto', 'foto_preview', 'category_id', 'harga_beli', 'harga_jual', 'stok', 'satuan', 'berat', 'diskon', 'tipe_diskon', 'keterangan', 'jumlah', 'tipe', 'tanggal', 'email', 'nama_lengkap', 'alamat', 'no_hp', 'supplier_id']);
    }

    public function submit()
    {
        if ($this->tipe == 1) {
            $this->validate([
                'jumlah' => 'required|min:1|numeric',
            ]);
        } elseif ($this->tipe == 2) {
            $this->validate([
                'jumlah' => "required|min:1|max:$this->stok|numeric",
            ]);
        }

        $message1 = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        if ($this->tipe == 1) {
            Menu::updateOrCreate(
                [
                    'id' => $this->data_id,
                ],
                [
                    'stok' => $this->stok + $this->jumlah,
                ]
            );

            Detailmenu::Create(
                [
                    'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                    'jumlah' => $this->jumlah,
                    'masuk' => $this->jumlah,
                    'total' => $this->stok + $this->jumlah,
                    'tipe' => $this->tipe,
                    'harga_beli' => $this->harga_beli,
                    'keterangan' => '(web) ' . $message1 . ' Manajemen Stok',
                    'deskripsi' => 'Manajemen Stok',
                    'menu_id' => $this->data_id,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );
        } elseif ($this->tipe == 2) {
            Menu::updateOrCreate(
                [
                    'id' => $this->data_id,
                ],
                [
                    'stok' => $this->stok - $this->jumlah,
                ]
            );

            Detailmenu::Create(
                [
                    'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                    'jumlah' => $this->jumlah,
                    'kurang' => $this->jumlah,
                    'total' => $this->stok - $this->jumlah,
                    'tipe' => $this->tipe,
                    'harga_beli' => $this->harga_beli,
                    'keterangan' => '(web) ' . $message1 . ' Manajemen Stok',
                    'deskripsi' => 'Manajemen Stok',
                    'menu_id' => $this->data_id,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );
        }

        $message1 = $this->tipe == 1 ? 'Ditambahkan' : 'Dikurangi';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Stok Telah $message1 !",
        ]);

        if ($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');
        } elseif ($this->type == $this->data_id) {

            $this->clear();
            $this->changemount($this->type);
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

        $this->clear();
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
        $data = Supplier::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Supplier Telah Dihapus !",
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.manajemen-stok.manajemen-stok',
            [
                'menu' => Menu::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')
                    ->where('delete', '1')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'kategori' => Category::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'detail' => Detailmenu::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'supplier' => Supplier::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
