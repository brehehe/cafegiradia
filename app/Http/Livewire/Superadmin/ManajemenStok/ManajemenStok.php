<?php

namespace App\Http\Livewire\Superadmin\ManajemenStok;

use App\Models\Category;
use App\Models\Detailmenu;
use App\Models\Menu;
use App\Models\Submenu;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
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
    public $jumlah = 0, $tanggal, $opsi_variant;
    public $email, $nama_lengkap, $alamat, $no_hp, $supplier_id, $submenu_id, $nama_kategori;

    public $tipe = 1, $type, $menus1;

    public $member_id = 0;
    public $selectedCategory = null;

    public $sortField = 'id';
    public $sortAsc = true;

    public function changemount($type)
    {
        $this->mount($type);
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

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
            auth()->user()->akun_id = auth()->user()->akun_id;

            if (is_numeric($this->type)) {

                $this->view = $type;
                $result = Menu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->find($type);
                $this->data_id = $result->id;
                $this->nama_menu = $result->nama_menu;
                $this->kode = $result->kode;
                $this->foto_preview = $result->foto;
                $this->nama_kategori = $result->nama_kategori;
                $this->keterangan = $result->keterangan;
                $this->deskripsi = $result->deskripsi;
                $this->tanggal1 = $result->tanggal1;
                $this->opsi_variant = $result->opsi_variant;
                $this->tanggal = Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y');

                $detail = Detailmenu::where('menu_id', $type)->first();
                $this->detail_id = $detail->id;

                if ($result->opsi_variant == 0) {
                    $submenu = Submenu::where('akun_id', Auth::user()->akun_id)->where('opsi_variant', $result->opsi_variant)->where('menu_id', $type)->first();
                    if ($submenu) {
                        $this->submenu_id = $submenu->id;
                        $this->stok = $submenu->in_stock;
                    }
                }
            }
        } else {
            return abort(404);
        }
    }

    public function updatedSubmenuId()
    {
        $submenu = Submenu::where('akun_id', Auth::user()->akun_id)->where('opsi_variant', $this->opsi_variant)->find($this->submenu_id);
        if ($submenu) {
            $this->stok = $submenu->in_stock;
        }
    }

    protected $messages = [
        // Menu
        'jumlah.required' => 'Harap Beri Stok !',
        'jumlah.min' => 'Harap Beri Angka Minimal 1',
        'jumlah.max' => "Harap Beri Angka Maksimal Stok",
        'jumlah.numeric' => 'Harap Beri Angka',
    ];

    public function tipe($tipe)
    {
        $this->tipe = $tipe;
        $this->reset('jumlah');
    }

    public function clear()
    {
        $this->reset(['data_id', 'detail_id', 'kategori_id', 'nama_menu', 'kode', 'foto', 'foto_preview', 'category_id', 'harga_beli', 'harga_jual', 'stok', 'satuan', 'berat', 'diskon', 'tipe_diskon', 'keterangan', 'jumlah', 'tipe', 'tanggal', 'email', 'nama_lengkap', 'alamat', 'no_hp', 'supplier_id','submenu_id']);
    }

    public function submit()
    {
        if ($this->opsi_variant == 0) {
            if ($this->tipe == 1) {
                $this->validate([
                    'jumlah' => 'required|min:1|numeric',
                ]);
            } elseif ($this->tipe == 2) {
                $this->validate([
                    'jumlah' => "required|min:1|max:$this->stok|numeric",
                ]);
            }

        } else {
            if ($this->tipe == 1) {
                $this->validate([
                    'submenu_id' => 'required',
                    'jumlah' => 'required|min:1|numeric',
                ]);
            } elseif ($this->tipe == 2) {
                $this->validate([
                    'submenu_id' => 'required',
                    'jumlah' => "required|min:1|max:$this->stok|numeric",
                ]);
            }

        }

        $message1 = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        if ($this->tipe == 1) {
            Submenu::updateOrCreate(
                [
                    'id' => $this->submenu_id,
                ],
                [
                    'in_stock' => $this->stok + $this->jumlah,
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
                    'submenu_id' => $this->submenu_id,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );
        } elseif ($this->tipe == 2) {
            Submenu::updateOrCreate(
                [
                    'id' => $this->data_id,
                ],
                [
                    'in_stock' => $this->stok - $this->jumlah,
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
        if ($this->member_id == '0') {
            $menus = Menu::with('category')
                ->when($this->selectedCategory, function ($query) {
                    $query->where('category_id', $this->selectedCategory);
                })
                ->search(trim($this->search))
                ->select('menus.id as id_menu', 'menus.*')
                ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                ->where('delete', '1')
                ->paginate($this->perPage);
        } else {
            $menus = Menu::with('category')
                ->when($this->selectedCategory, function ($query) {
                    $query->where('category_id', $this->selectedCategory);
                })
                ->search(trim($this->search))
                ->select('menus.id as id_menu', 'menus.*')
                ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                ->where('akun_id', $this->member_id)
                ->where('delete', '1')
                ->paginate($this->perPage);
        }

        return view(
            'livewire.superadmin.manajemen-stok.manajemen-stok',
            [
                'menu' => Menu::with('category')
                    ->when($this->selectedCategory, function ($query) {
                        $query->where('category_id', $this->selectedCategory);
                    })
                    ->search(trim($this->search))
                    ->select('menus.id as id_menu', 'menus.*')
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->paginate($this->perPage),
                'menus' => $menus,
                'submenu' => Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->type)->get(),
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
                'user' => User::get(),

            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
