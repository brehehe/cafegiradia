<?php

namespace App\Http\Livewire\Superadmin\Menu;

use App\Models\Category;
use App\Models\Detailmenu;
use App\Models\Menu as ModelsMenu;
use App\Models\Submenu;
use App\Models\Topping;
use App\Models\User;
use Carbon\Carbon;
use File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Menu extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_menu, $foto, $foto_preview, $kode, $category_id, $harga_beli = 0, $stok = '0';
    public $harga, $nama_varian, $keterangan, $name_kategori;
    public $in_stock, $alert_at;
    public $modal;
    public $updateMode = false;
    public $selectTopping = [];
    public $perPage = 10, $search;
    public $type, $data_id, $detail_id, $supplier_id;

    public $kategori_id, $nama_kategori, $view, $tanggal1, $deskripsi, $opsi_variant = 0, $o_variant;
    public $selectedCategory = null;
    public $sortField = 'id', $sortField_kat = 'id';
    public $sortAsc = true, $sortAsc_kat = true;
    public $member_id = 0, $check, $edit, $varian_edit, $harga_edit, $stock_edit, $harga_beli_edit, $alert_edit, $varian_id, $var_id, $name_category = 0;
    public $inputs = [];
    public $i = 1;
    public $avg_cost_ingridients, $sub_id;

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

    public function close($id)
    {
        $this->reset(['inputs', 'i', 'var_id', 'harga', 'nama_varian', 'in_stock', 'alert_at', 'harga_beli', 'edit', 'varian_id', 'varian_edit', 'harga_edit']);
    }

    protected $listeners = [
        'pembelianUpdated' => 'updateCartTotal',
        'remove' => 'updateCartTotal',
        'clearCart' => 'updateCartTotal',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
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
                $this->keterangan = $result->keterangan;
                $this->deskripsi = $result->deskripsi;
                $this->tanggal1 = $result->tanggal1;
                $this->opsi_variant = $result->opsi_variant;
                $this->selectTopping = json_decode($result->topping_id);

                $sub = Submenu::where('akun_id', Auth::user()->akun_id)->where('opsi_variant', 0)->where('menu_id', $type)->first();
                if ($this->opsi_variant == 0) {
                    if ($sub) {
                        $this->sub_id = $sub->id;
                        $this->harga = $sub->harga;
                        $this->in_stock = $sub->in_stock;
                        $this->alert_at = $sub->alert_at;
                        $this->harga_beli = $sub->avg_cost;
                        $this->avg_cost_ingridients = $sub->avg_cost_ingridients;

                    }
                }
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
        } else {
            return abort(404);
        }
    }

    public function updatedOpsiVariant()
    {
        if (is_numeric($this->type)) {
            // $menu = Modelsmenu::where('akun_id', auth()->user()->akun_id)->find($this->type);
            // $menu->opsi_variant = $this->opsi_variant;
            // $menu->save();
        } elseif ($this->type == 'tambah') {
            $this->reset(['inputs', 'i', 'var_id', 'harga', 'nama_varian', 'in_stock', 'alert_at', 'harga_beli', 'varian_id']);
        }

    }

    public function batal()
    {
        $this->reset(['varian_edit', 'varian_id', 'harga_edit']);
    }

    public function edit_varian($id)
    {
        $this->edit = $id;

        $data = Submenu::find($id);
        $this->varian_id = $data['id'];
        $this->o_variant = $data['opsi_variant'];
        $this->varian_edit = $data['nama_varian'];
        $this->harga_edit = $data['harga'];
        $this->stock_edit = $data['in_stock'];
        $this->alert_edit = $data['alert_at'];
        $this->harga_beli_edit = $data['avg_cost'];
    }

    public function updateCartTotal()
    {
        if (auth()->user()->role == 'super_admin') {
            $category = Category::where('akun_id', auth()->user()->akun_id)->where('slug', 'uncategorized')->first();
            $this->nama_kategori = $category->nama_kategori;
            if (is_numeric($this->type)) {
                $result = ModelsMenu::where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->find($this->type);
                $this->data_id = $result->id;
                $this->nama_menu = $result->nama_menu;
                $this->kode = $result->kode;
                $this->foto_preview = $result->foto;
                $this->nama_kategori = $result->nama_kategori;
                $this->keterangan = $result->keterangan;
                $this->deskripsi = $result->deskripsi;
                $this->tanggal1 = $result->tanggal1;
                $this->opsi_variant = $result->opsi_variant;
                $this->selectTopping = json_decode($result->topping_id);

                $sub = Submenu::where('akun_id', Auth::user()->akun_id)->where('opsi_variant', 0)->where('menu_id', $this->type)->first();
                if ($this->opsi_variant == 0) {
                    if ($sub) {
                        $this->sub_id = $sub->id;
                        $this->harga = $sub->harga;
                        $this->in_stock = $sub->in_stock;
                        $this->alert_at = $sub->alert_at;
                        $this->harga_beli = $sub->avg_cost;
                        $this->avg_cost_ingridients = $sub->avg_cost_ingridients;
                    }
                }
                $detail = Detailmenu::where('menu_id', $this->type)->where('submenu_id', $sub->id)->first();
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
        } else {
            return abort(404);
        }
    }

    public function menu($type)
    {
        $this->mount($type);
    }

    public function update_varian()
    {
        if ($this->opsi_variant == 1) {
            $this->validate([
                'varian_edit' => 'required',
                'harga_edit' => 'required',
                'alert_edit' => 'required',
                'stock_edit' => 'required',
                'harga_beli_edit' => 'required',
            ]);
        } else {
            $this->validate([
                'harga_edit' => 'required',
                'alert_edit' => 'required',
                'stock_edit' => 'required',
                'harga_beli_edit' => 'required',
            ]);
        }

        Submenu::find($this->varian_id)->update([
            'nama_varian' => $this->varian_edit,
            'harga' => $this->harga_edit,
            'in_stock' => $this->stock_edit,
            'alert_at' => $this->alert_edit,
            'avg_cost' => $this->harga_beli_edit,
            'opsi_variant' => $this->opsi_variant,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Varian dan Harga Telah Diedit !",
        ]);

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
        'harga.0.required' => 'Harap Beri Harga Jual !',
        'harga.required' => 'Harap Beri Harga Jual !',
        'harga.*.required' => 'Harap Beri Harga Jual !',
        'foto.required' => 'Harap Beri Foto !',
        'nama_varian.0.required' => 'Harap Beri Nama Varian',
        'nama_varian.*.required' => 'Harap Beri Nama Varian',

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
        $this->reset(['data_id', 'nama_kategori', 'kategori_id', 'nama_menu', 'kode', 'foto', 'foto_preview', 'selectTopping', 'category_id', 'keterangan', 'supplier_id', 'deskripsi', 'name_kategori', 'nama_varian', 'in_stock', 'alert_at', 'harga_beli', 'inputs', 'i', 'var_id', 'harga', 'nama_varian', 'in_stock', 'alert_at', 'harga_beli', 'varian_id']);
    }

    public function submit_varian($id)
    {
        $this->validate([
            'nama_varian.0' => 'required',
            'nama_varian.*' => 'required',
            'harga.0' => 'required',
            'harga.*' => 'required',
        ]);

        foreach ($this->nama_varian as $key => $value) {
            $sub = Submenu::create(
                [
                    'nama_varian' => $this->nama_varian[$key],
                    'harga' => $this->harga[$key] ?? '0'[$key],
                    'in_stock' => $this->in_stock[$key] ?? '0',
                    'alert_at' => $this->alert_at[$key] ?? '0',
                    'avg_cost' => $this->harga_beli[$key] ?? '0',
                    'opsi_variant' => $this->opsi_variant,
                    'akun_id' => auth()->user()->akun_id,
                    'menu_id' => $id,
                ]
            );

            $message1 = $this->var_id ? 'Diperbarui' : 'Ditambahkan';

            Detailmenu::updateOrCreate(
                [
                    'id' => $this->detail_id,
                    'menu_id' => $id,
                    'submenu_id' => $sub->id,
                ],
                [
                    'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                    'jumlah' => $this->in_stock[$key] ?? '0',
                    'masuk' => $this->in_stock[$key] ?? '0',
                    'total' => $this->in_stock[$key] ?? '0',
                    'tipe' => '0',
                    'keterangan' => $this->keterangan,
                    'deskripsi' => '(web) ' . $message1 . ' Menu Baru',
                    'akun_id' => auth()->user()->akun_id,
                    'supplier_id' => $this->supplier_id,
                    'tanggal1' => $this->tanggal1,
                    'tanggal1' => date('Y-m-d'),
                    'tahun' => Date('Y'),
                    'bulan' => date('m'),
                    'hari' => date('d'),
                ]
            );
        }

        $message = $this->var_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Varian Telah $message !",
        ]);

        $this->reset(['inputs', 'i', 'harga', 'nama_varian', 'in_stock', 'alert_at', 'harga_beli']);

    }

    public function submit()
    {
        if ($this->type == 'tambah') {
            if ($this->opsi_variant == 1) {
                $this->validate([
                    'nama_menu' => 'required',
                    'kode' => 'required',
                    'foto' => 'nullable|image',
                    'nama_varian.0' => 'required',
                    'nama_varian.*' => 'required',
                    'harga.0' => 'required',
                    'harga.*' => 'required',
                    'deskripsi' => 'required',
                ]);
            } elseif ($this->opsi_variant == 0) {
                $this->validate([
                    'nama_menu' => 'required',
                    'kode' => 'required',
                    'foto' => 'nullable|image',
                    'harga' => 'required',
                    'deskripsi' => 'required',
                ]);
            }
        } elseif (is_numeric($this->type)) {
            if ($this->opsi_variant == 0) {
                $this->validate([
                    'nama_menu' => 'required',
                    'kode' => 'required',
                    'foto' => 'nullable|image',
                    'deskripsi' => 'required',
                ]);
            } else {
                $this->validate([
                    'nama_menu' => 'required',
                    'kode' => 'required',
                    'foto' => 'nullable|image',
                    'deskripsi' => 'required',
                ]);
            }
        }

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = ModelsMenu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($this->data_id);

        $message1 = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $cek = Category::where('akun_id', Auth::user()->akun_id)->where('nama_kategori', $this->nama_kategori)->first();

        $Menu = ModelsMenu::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'nama_menu' => $this->nama_menu,
                'kode' => $this->kode,
                'foto' => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),
                'nama_kategori' => $cek->nama_kategori,
                'slug' => $cek->slug,
                'opsi_variant' => $this->opsi_variant,
                'keterangan' => '(web) ' . $message1 . ' Menu Baru',
                'deskripsi' => $this->deskripsi,
                'akun_id' => auth()->user()->akun_id,
                'supplier_id' => $this->supplier_id,
                'topping_id' => json_encode($this->selectTopping),
                'delete' => '1',
            ]
        );

        $sub = Submenu::where('akun_id', Auth::user()->akun_id)->where('opsi_variant', $this->opsi_variant)->where('menu_id', $this->type)->get();
        if ($sub) {
            if (is_numeric($this->type)) {
                if ($sub->count() == 0) {

                    $cek = ModelsMenu::where('akun_id', Auth::user()->akun_id)->find($this->type);
                    if ($this->opsi_variant == 1) {
                        $cek->opsi_variant = 0;
                        $cek->save();
                        $this->opsi_variant = 0;

                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'warning',
                            'message' => "Dengan Varian Tidak Boleh Kosong !",
                        ]);

                    } else {
                        $sub = Submenu::updateOrCreate(
                            [
                                'id' => $this->sub_id,
                                'menu_id' => $this->data_id,
                                'opsi_variant' => $this->opsi_variant,
                            ],
                            [
                                'harga' => $this->harga ?? '0',
                                'in_stock' => $this->in_stock ?? '0',
                                'alert_at' => $this->alert_at ?? '0',
                                'avg_cost' => $this->harga_beli ?? '0',
                                'akun_id' => auth()->user()->akun_id,
                            ]
                        );

                        $cek->opsi_variant = 1;
                        $cek->save();
                        $this->opsi_variant = 1;

                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'warning',
                            'message' => "Tanpa Varian Tidak Boleh Kosong !",
                        ]);
                    }
                }
            }
        }

        if ($this->opsi_variant == 1) {
            if ($this->type == 'tambah') {
                if (!empty($this->nama_varian[0])) {
                    foreach ($this->nama_varian as $key => $value) {
                        $sub = Submenu::create(
                            [
                                'nama_varian' => $this->nama_varian[$key],
                                'harga' => $this->harga[$key] ?? '0'[$key],
                                'in_stock' => $this->in_stock[$key] ?? '0',
                                'alert_at' => $this->alert_at[$key] ?? '0',
                                'avg_cost' => $this->harga_beli[$key] ?? '0',
                                'opsi_variant' => $this->opsi_variant,
                                'akun_id' => auth()->user()->akun_id,
                                'menu_id' => $Menu->id,
                            ]
                        );

                        Detailmenu::updateOrCreate(
                            [
                                'id' => $this->detail_id,
                                'menu_id' => $this->data_id,
                                'submenu_id' => $sub->id,
                            ],
                            [
                                'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                                'jumlah' => $this->in_stock[$key] ?? '0',
                                'masuk' => $this->in_stock[$key] ?? '0',
                                'total' => $this->in_stock[$key] ?? '0',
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
                    }
                }
            }
        } elseif ($this->opsi_variant == 0) {
            if (!empty($this->harga)) {
                if ($this->type == 'tambah') {
                    $sub = Submenu::Create(
                        [
                            'harga' => $this->harga ?? '0',
                            'in_stock' => $this->in_stock ?? '0',
                            'alert_at' => $this->alert_at ?? '0',
                            'avg_cost' => $this->harga_beli ?? '0',
                            'opsi_variant' => $this->opsi_variant,
                            'akun_id' => auth()->user()->akun_id,
                            'menu_id' => $Menu->id,
                        ]
                    );
                } elseif (is_numeric($this->type)) {
                    if ($this->opsi_variant == 0) {
                        $sub = Submenu::updateOrCreate(
                            [
                                'id' => $this->sub_id,
                                'menu_id' => $this->data_id,
                                'opsi_variant' => $this->opsi_variant,
                            ],
                            [
                                'harga' => $this->harga ?? '0',
                                'in_stock' => $this->in_stock ?? '0',
                                'alert_at' => $this->alert_at ?? '0',
                                'avg_cost' => $this->harga_beli ?? '0',
                                'akun_id' => auth()->user()->akun_id,
                            ]
                        );
                    }
                }

                Detailmenu::updateOrCreate(
                    [
                        'id' => $this->detail_id,
                        'menu_id' => $this->data_id,
                        'submenu_id' => $this->sub_id,
                    ],
                    [
                        'tanggal' => Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'),
                        'jumlah' => $this->in_stock,
                        'masuk' => $this->in_stock,
                        'total' => $this->in_stock,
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
                        'sub_id' => $sub->id,
                    ]
                );
            }
        }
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
            'nama_varian.0' => 'required',
            'nama_varian.*' => 'required',
        ]);
    }

    public function delete($id)
    {
        $data = ModelsMenu::where('akun_id', auth()->user()->akun_id)
            ->where('delete', '1')
            ->find($id);
        $submenu = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $id)->first();
        if (!empty($submenu->avg_cost_ingridients)) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Harap Hapus Ingredients !",
            ]);
        } else {
            File::delete(public_path('storage/' . $data->foto));
            $data->delete = '2';
            $data->foto = null;
            $data->save();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Menu Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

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

    public function variant($type)
    {
        $this->var_id = $type;
    }

    public function submit_kategori()
    {
        $this->validate([
            'name_kategori' => 'required',
        ]);

        if ($this->kategori_id) {
            $data = Category::where('akun_id', auth()->user()->akun_id)->find($this->kategori_id);
            $kategori = ModelsMenu::where('akun_id', auth()->user()->akun_id)->where('nama_kategori', $data->nama_kategori)->get();
            foreach ($kategori as $item) {
                $item->nama_kategori = $this->name_kategori;
                $item->save();
            }
        }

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

        $this->reset(['name_kategori', 'kategori_id']);
        $this->emit('pembelianUpdated' . ($this->type));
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
        $slug_kategori = $slug->slug;
        foreach ($kategori as $item) {
            $item->nama_kategori = $cek;
            $item->slug = $slug_kategori;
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

    public function delete_varian($id)
    {
        $data = Submenu::where('akun_id', auth()->user()->akun_id)->find($id);
        $sub = DetailMenu::where('akun_id', Auth::user()->akun_id)->where('submenu_id', $id)->first();

        $data->delete();
        $sub->delete();
        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Varian Telah Dihapus !",
        ]);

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

    public function sortBy_kat($field_kat)
    {
        if ($this->sortField_kat === $field_kat) {
            $this->sortAsc_kat = !$this->sortAsc_kat;
        } else {
            $this->sortAsc_kat = true;
        }

        $this->sortField_kat = $field_kat;
    }

    public function render()
    {
        if ($this->member_id == '0') {
            $menus = ModelsMenu::with('category')
                ->when($this->selectedCategory, function ($query) {
                    $query->where('category_id', $this->selectedCategory);
                })
                ->search(trim($this->search))
                ->select('menus.id as id_menu', 'menus.*')
                ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                ->where('delete', '1')
                ->paginate($this->perPage);
        } else {
            $menus = ModelsMenu::with('category')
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

        if (is_numeric($this->type)) {
            if ($this->opsi_variant == 1) {
                $this->submenu = Submenu::where('akun_id', auth()->user()->akun_id)
                    ->where('menu_id', $this->type)
                    ->where('opsi_variant', $this->opsi_variant)
                    ->get();
            } elseif ($this->opsi_variant == 0) {
                $this->submenu = Submenu::where('akun_id', auth()->user()->akun_id)
                    ->where('menu_id', $this->type)
                    ->where('opsi_variant', $this->opsi_variant)
                    ->first();
            }
        }

        return view(
            'livewire.superadmin.menu.menu',
            [
                'menu' => ModelsMenu::with('category')
                    ->when($this->name_category, function ($query) {
                        $query->where('nama_kategori', $this->name_category);
                    })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->where('delete', '1')
                    ->paginate($this->perPage),
                'menus' => $menus,
                'kategori' => Category::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->whereNotIn('nama_kategori', ['Uncategorized'])
                    ->orderBy($this->sortField_kat, $this->sortAsc_kat ? 'asc' : 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'kategori1' => Category::orderBy('id', 'asc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'views' => ModelsMenu::where('id', $this->view)
                    ->where('delete', '1')
                    ->where('akun_id', auth()->user()->akun_id)->first(),
                'user' => User::get(),
                'topping' => Topping::where('akun_id', Auth::user()->akun_id)->get(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
