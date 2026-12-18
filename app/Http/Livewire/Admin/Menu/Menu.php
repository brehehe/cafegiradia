<?php

namespace App\Http\Livewire\Admin\Menu;

use App\Models\Category;
use App\Models\Detailmenu;
use App\Models\Menu as ModelsMenu;
use App\Models\Supplier;
use Carbon\Carbon;
use File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Menu extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_menu, $foto, $foto_preview, $kode, $category_id, $name_kategori, $harga_beli = 0, $harga_jual = 0, $stok = '0', $satuan, $berat = '0', $diskon = '0', $tipe_diskon = '0', $keterangan;

    public $email, $nama_lengkap, $alamat, $no_hp, $supplier_id;

    public $modal;

    public $perPage = 10, $search;
    public $type, $data_id, $detail_id;

    public $kategori_id, $nama_kategori, $view, $tanggal1, $deskripsi;
    public $selectedCategory = null, $sortField = 'nama_menu', $sortDirection = 'asc';
    public $member_id = 0;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField = $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->type = $type;
            $category = Category::where('akun_id', auth()->user()->akun_id)->where('slug', 'uncategorized')->first();
            $this->nama_kategori = $category->nama_kategori;
            if (is_numeric($this->type)) {
                $result = ModelsMenu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->find($type);
                $this->data_id = $result->id;
                $this->nama_menu = $result->nama_menu;
                $this->kode = $result->kode;
                $this->foto_preview = $result->foto;
                $this->nama_kategori = $result->nama_kategori;
                $this->harga_beli = $result->harga_beli;
                $this->harga_jual = $result->harga_jual;
                $this->stok = $result->stok;
                $this->satuan = $result->satuan;
                $this->berat = $result->berat;
                $this->diskon = $result->diskon;
                $this->tipe_diskon = $result->tipe_diskon;
                $this->keterangan = $result->keterangan;
                $this->deskripsi = $result->deskripsi;
                $this->tanggal1 = $result->tanggal1;

                $detail = Detailmenu::where('menu_id', $this->type)->first();
                $this->detail_id = $detail->id;
            } elseif (!is_numeric($this->type)) {
                $noUrutAkhir = DB::table('menus')->where('akun_id', auth()->user()->akun_id)->max('kode');
                $no = 1;
                if (!empty($noUrutAkhir)) {
                    $this->kode = sprintf("%03s", abs($noUrutAkhir + 1));
                } elseif (empty($noUrutAkhir)) {
                    $this->kode = auth()->user()->id . date('Ymd') . sprintf("%03s", $no);
                }

                $this->tanggal1 = auth()->user()->id . date('Y-m-d');
            }
        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    protected $messages = [
        // Menu
        'nama_menu.required' => 'Harap Beri Nama Menu !',
        'nama_menu.min' => 'Minimal 1 Karakter !',
        'nama_menu.max' => 'Maximal 100 Karakter !',
        'kode.required' => 'Harap Beri Kode !',
        'deskripsi.required' => 'Harap Beri Deskripsi !',
        'harga_beli.required' => 'Harap Beri Harga Beli !',
        'harga_jual.required' => 'Harap Beri Harga Jual !',
        'harga_jual.min' => 'Harap Melebihi Harga Beli !',
        'stok.required' => 'Harap Beri Stok !',
        'stok.min' => 'Min 1 !',
        'foto.required' => 'Harap Beri Foto !',
        'diskon.min' => 'Harap Beri Angka 1 - 100',
        'diskon.max' => 'Harap Beri Angka 1 - 100',
        'diskon.numeric' => 'Harap Beri Angka',

        // Kategori
        'name_kategori.required' => 'Harap Beri Nama Kategori !',

        // Supplier
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'nama_lengkap.required' => 'Harap isi Nama Lengkap !',
        'alamat.required' => 'Harap isi Alamat !',
        'no_hp.required' => 'Harap isi No Telepon !',
        'no_hp.numeric' => 'Harap Masukan Angka !',
    ];

    public function clear()
    {
        $this->reset(['data_id', 'nama_kategori', 'kategori_id', 'nama_menu', 'kode', 'foto', 'foto_preview', 'category_id', 'harga_beli', 'harga_jual', 'stok', 'satuan', 'berat', 'diskon', 'tipe_diskon', 'keterangan', 'email', 'nama_lengkap', 'alamat', 'no_hp', 'supplier_id', 'deskripsi','name_kategori']);
    }

    public function submit()
    {
        $this->validate([
            'nama_menu' => 'required',
            'kode' => 'required',
            'foto' => 'nullable|image',
            'harga_beli' => 'required',
            'harga_jual' => 'required|numeric|min:' . $this->harga_beli,
            'diskon' => 'numeric|min:0|max:100',
            'stok' => 'required',
            'deskripsi' => 'required',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = ModelsMenu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($this->data_id);

        $message1 = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $Menu = ModelsMenu::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'nama_menu' => $this->nama_menu,
                'kode' => $this->kode,
                'foto' => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),
                'nama_kategori' => $this->nama_kategori,
                'harga_beli' => $this->harga_beli,
                'harga_jual' => $this->harga_jual,
                'stok' => $this->stok,
                'satuan' => $this->satuan,
                'berat' => $this->berat,
                'diskon' => $this->diskon,
                'tipe_diskon' => $this->tipe_diskon,
                'keterangan' => '(web) ' . $message1 . ' Menu Baru',
                'deskripsi' => $this->deskripsi,
                'akun_id' => auth()->user()->akun_id,
                'supplier_id' => $this->supplier_id,
                'delete' => '1',
            ]
        );

        Detailmenu::updateOrCreate(
            [
                'id' => $this->detail_id,
                'menu_id' => $this->data_id,
            ],
            [
                'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                'jumlah' => $this->stok,
                'masuk' => $this->stok,
                'total' => $this->stok,
                'tipe' => '0',
                'keterangan' => $this->keterangan,
                'deskripsi' => '(web) ' . $message1 . ' Menu Baru',
                'menu_id' => $Menu->id,
                'akun_id' => auth()->user()->akun_id,
                'supplier_id' => $this->supplier_id,
                'tanggal1' => $this->tanggal1,
                'tanggal1' => date('Y-m-d'),
                'tahun' => Date('Y'),
                'bulan' => date('m'),
                'hari' => date('d'),
            ]
        );

        if ($this->foto) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->foto));
            }
        }

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Menu Telah $message !",
        ]);

        if ($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');
        } elseif ($this->type == $this->data_id) {

            $this->clear();
            $this->changemount($this->type);
        }
    }

    public function updated($name)
    {
        $this->validateOnly($name, [
            'nama_menu' => 'required|min:1|max:100',
            'kode' => 'required',
            'foto' => 'nullable|image',
            'harga_beli' => 'required',
            'harga_jual' => 'required|numeric|min:' . $this->harga_beli,
            'diskon' => 'numeric|min:0|max:100',
            'stok' => 'required',
        ]);
    }

    public function delete($id)
    {
        $data = ModelsMenu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($id);
        File::delete(public_path('storage/' . $data->foto));
        $data->delete = '2';
        $data->foto = null;
        $data->save();
        // Detailmenu::where('menu_id', $id)->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Menu Telah Dihapus !",
        ]);
    }
    public function delete_foto($id)
    {
        $data = ModelsMenu::where('akun_id', auth()->user()->akun_id)->find($id);
        File::delete(public_path('storage/' . $data->foto));
        ModelsMenu::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'foto' => null,
            ]
        );

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Foto Berhasil Dihapus",
        ]);

        if ($this->type == $this->data_id) {

            $this->clear();
            $this->changemount($id);
        }
    }

    // DetailGallery

    public function modal()
    {
    }

    public function view($type)
    {
        $this->view = $type;
        $result = ModelsMenu::find($type);
        $this->data_id = $result->id;
        $this->nama_menu = $result->nama_menu;
        $this->kode = $result->kode;
        $this->foto_preview = $result->foto;
        $this->nama_kategori = $result->nama_kategori;
        $this->harga_beli = $result->harga_beli;
        $this->harga_jual = $result->harga_jual;
        $this->stok = $result->stok;
        $this->satuan = $result->satuan;
        $this->berat = $result->berat;
        $this->diskon = $result->diskon;
        $this->tipe_diskon = $result->tipe_diskon;
        $this->deskripsi = $result->deskripsi;
        $this->keterangan = $result->keterangan;
    }

    public function submit_kategori()
    {
        $this->validate([
            'name_kategori' => 'required',
        ]);

        Category::updateOrCreate(
            [
                'id' => $this->kategori_id,
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'slug' => Str::slug($this->name_kategori),
                'nama_kategori' => $this->name_kategori,
                'akun_id' => auth()->user()->akun_id,
            ]
        );

        $message = $this->kategori_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Telah $message !",
        ]);

        $this->reset('name_kategori', 'kategori_id');
    }

    public function edit_kategori($id)
    {
        $result = Category::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->kategori_id = $result->id;
        $this->name_kategori = $result->nama_kategori;
    }

    public function delete_kategori($id)
    {
        $data = Category::where('akun_id', auth()->user()->akun_id)->find($id);
        $kategori = ModelsMenu::where('akun_id', auth()->user()->akun_id)->where('nama_kategori', $data->nama_kategori)->get();
        $slug = Category::where('akun_id', auth()->user()->akun_id)->where('slug', 'uncategorized')->first();
        $cek = $slug->nama_kategori;
        foreach ($kategori as $item) {
            $item->nama_kategori = $cek;
            $item->save();
        }
        $data = Category::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Telah Dihapus !",
        ]);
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

        $this->reset('email', 'nama_lengkap', 'alamat', 'no_hp');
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
        $data = Supplier::where('akun_id', auth()->user()->akun_id)->find($id);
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
            'livewire.admin.menu.menu',
            [
                'menu' => ModelsMenu::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })->search(trim($this->search))
                    ->select('menus.id as id_menu', 'menus.*')->orderBy($this->sortField, $this->sortDirection)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->paginate($this->perPage),
                'kategori' => Category::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'asc')->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'kategori1' => Category::orderBy('id', 'asc')->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'supplier' => Supplier::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'supplier1' => Supplier::orderBy('id', 'desc')->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'views' => ModelsMenu::where('id', $this->view)
                    ->where('delete', '1')
                    ->where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
