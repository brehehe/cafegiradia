<?php

namespace App\Http\Livewire\Superadmin\Ingredients;

use App\Models\DetailRecipe;
use App\Models\Ingredients as ModelsIngredients;
use App\Models\IngredientsCategory;
use App\Models\RecipeSave;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Ingredients extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search, $type;
    public $sortField_kat = 'id';
    public $sortAsc_kat = true, $unit_sat;
    public $kategori_id, $name_kategori, $nama_kategori, $ingredients_name, $unit_id;
    public $in_stock = 0, $alert_at = 0, $harga_beli = 0, $ingredients_id, $bahan_id;
    public $menu_id, $submenu_id, $submenu, $avg_cost;
    public $qty, $ingredient_id, $data_id;
    public $edit, $qty_edit, $resep_id, $opsi_variant, $raw_ingredients, $ingredients_ra, $name_category;

    public function changemount($type)
    {
        if ($type == 'data') {
            $this->reset(['kategori_id', 'name_kategori', 'nama_kategori', 'ingredients_name', 'unit_id', 'in_stock', 'alert_at', 'harga_beli', 'ingredients_id', 'bahan_id', 'submenu', 'avg_cost', 'data_id', 'edit', 'qty_edit', 'resep_id', 'opsi_variant', 'raw_ingredients']);
            $this->mount($type);
        } elseif ($type == 'raw_ingredients') {
            $this->reset(['kategori_id', 'name_kategori', 'nama_kategori', 'ingredients_name', 'unit_id', 'in_stock', 'alert_at', 'harga_beli', 'ingredients_id', 'bahan_id', 'submenu', 'avg_cost', 'data_id', 'edit', 'qty_edit', 'resep_id', 'opsi_variant', 'raw_ingredients']);
            $this->mount($type);
        } elseif ($type == 'semi_raw_ingredients') {
            $this->reset(['kategori_id', 'name_kategori', 'nama_kategori', 'ingredients_name', 'unit_id', 'in_stock', 'alert_at', 'harga_beli', 'ingredients_id', 'bahan_id', 'submenu', 'avg_cost', 'data_id', 'edit', 'qty_edit', 'resep_id', 'opsi_variant', 'raw_ingredients']);
            $this->mount($type);
        } elseif (is_numeric($type)) {
            $this->mount($type);
        }
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
            $category = IngredientsCategory::where('akun_id', auth()->user()->akun_id)->where('slug', 'uncategorized')->first();
            $this->nama_kategori = $category->nama_kategori;
            if (is_numeric($type)) {
                $ingredients = ModelsIngredients::where('akun_id', auth()->user()->akun_id)->find($type);
                $this->ingredients_name = $ingredients->ingredients_name;
                $this->nama_kategori = $ingredients->nama_kategori;
                $this->unit_id = $ingredients->unit_id;
                $this->in_stock = $ingredients->in_stock;
                $this->alert_at = $ingredients->alert_at;
                $this->harga_beli = $ingredients->avg_cogs;
                $this->raw_ingredients = $ingredients->raw_ingredients;
                $this->bahan_id = $ingredients->id;
                $this->unit_sat = Unit::find($ingredients->unit_id);
            } elseif ($type == 'semi_raw_ingredients') {
                $data = RecipeSave::where('akun_id', auth()->user()->akun_id)->get();
                foreach ($data as $item) {
                    $item->delete();
                }
            }
        } else {
            return abort(404);
        }
    }

    public function back()
    {
        $this->reset('submenu');
    }

    public function close()
    {
        $this->reset(['submenu', 'avg_cost', 'ingredient_id']);
    }

    public function delete_ingredients($id)
    {
        ModelsIngredients::where('akun_id', Auth::user()->akun_id)->where('id', $id)->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'warning',
            'message' => "Ingredients Tidak Boleh Kosong !",
        ]);
    }

    public function sub_id($id)
    {
        $this->submenu = ModelsIngredients::where('raw_ingredients', 2)->where('akun_id', auth()->user()->akun_id)->find($id);
        $submenu = ModelsIngredients::where('raw_ingredients', 2)->where('akun_id', auth()->user()->akun_id)->find($id);
        if ($submenu) {
            if (is_numeric($this->type)) {
                $Recipe = DetailRecipe::where('akun_id', auth()->user()->akun_id)->where('ingredients_id', $submenu->id)->where('bahan_id', $this->type)->first();
                $this->avg_cost = $submenu->avg_cogs;
                $this->ingredient_id = $submenu->id;
                $this->resep_id = $Recipe->bahan_id ?? '';
                $this->qty = $Recipe->qty ?? '';
            } elseif ($this->type == 'semi_raw_ingredients') {
                $Recipe = RecipeSave::where('akun_id', auth()->user()->akun_id)->where('ingredients_id', $submenu->id)->first();
                $this->avg_cost = $submenu->avg_cogs;
                $this->ingredient_id = $submenu->id;
                $this->qty = $Recipe->qty ?? '';
            }
        }
    }

    public function edit_resep($id)
    {
        if ($this->type == 'semi_raw_ingredients') {
            $this->edit = $id;

            $recipe = RecipeSave::where('akun_id', Auth::user()->akun_id)->find($id);
            $this->qty_edit = $recipe->qty;
            $this->data_id = $id;
            $submenu = ModelsIngredients::where('raw_ingredients', 2)->where('akun_id', auth()->user()->akun_id)->find($recipe->ingredients_id);
            $this->avg_cost = $submenu->avg_cogs;
        } elseif (is_numeric($this->type)) {
            $this->edit = $id;

            $recipe = DetailRecipe::where('akun_id', Auth::user()->akun_id)->find($id);
            $this->qty_edit = $recipe->qty;
            $this->data_id = $id;
            $this->resep_id = $recipe->bahan_id;
            $submenu = ModelsIngredients::where('raw_ingredients', 2)->where('akun_id', auth()->user()->akun_id)->find($recipe->ingredients_id);
            $this->avg_cost = $submenu->avg_cogs;
        }

    }

    public function update_resep()
    {
        if ($this->type == 'semi_raw_ingredients') {
            $this->validate([
                'qty_edit' => 'required',
            ]);

            RecipeSave::updateOrCreate(
                [
                    'id' => $this->data_id,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty_edit,
                    'avg_cost' => ($this->qty_edit * $this->avg_cost),
                ]
            );

            $this->edit = null;
            $this->reset(['qty_edit']);
        } elseif (is_numeric($this->type)) {
            $this->validate([
                'qty_edit' => 'required',
            ]);

            DetailRecipe::updateOrCreate(
                [
                    'id' => $this->data_id,
                    'bahan_id' => $this->type,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty_edit,
                    'avg_cost' => ($this->qty_edit * $this->avg_cost),
                ]
            );
            $sum = DetailRecipe::where('akun_id', auth()->user()->akun_id)->where('bahan_id', $this->type)->sum('avg_cost');
            $ingredients = ModelsIngredients::where('akun_id', Auth::user()->akun_id)->find($this->type);
            $ingredients->avg_cogs = $sum;
            $ingredients->save();

            $this->edit = null;
            $this->reset(['qty_edit']);
        }
    }

    public function updatedQtyEdit()
    {
        if ($this->type == 'semi_raw_ingredients') {
            $this->validate([
                'qty_edit' => 'required',
            ]);

            RecipeSave::updateOrCreate(
                [
                    'id' => $this->data_id,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty_edit,
                    'avg_cost' => ($this->qty_edit * $this->avg_cost),
                ]
            );
        } elseif (is_numeric($this->type)) {
            $this->validate([
                'qty_edit' => 'required',
            ]);

            DetailRecipe::updateOrCreate(
                [
                    'id' => $this->data_id,
                    'bahan_id' => $this->resep_id,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty_edit,
                    'avg_cost' => ($this->qty_edit * $this->avg_cost),
                ]
            );
            $sum = DetailRecipe::where('akun_id', auth()->user()->akun_id)->where('bahan_id', $this->type)->sum('avg_cost');
            $ingredients = ModelsIngredients::where('akun_id', Auth::user()->akun_id)->find($this->type);
            $ingredients->avg_cogs = $sum;
            $ingredients->save();
        }
    }

    public function save()
    {
        $this->validate(
            [
                'qty' => 'required',
            ]
        );

        if (is_numeric($this->type)) {
            DetailRecipe::updateOrCreate(
                [
                    'ingredients_id' => $this->ingredient_id,
                    'bahan_id' => $this->type,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty,
                    'avg_cost' => ($this->qty * $this->avg_cost),
                ]
            );

            $sum = DetailRecipe::where('akun_id', auth()->user()->akun_id)->where('bahan_id', $this->type)->sum('avg_cost');
            $ingredients = ModelsIngredients::where('akun_id', Auth::user()->akun_id)->find($this->type);
            $ingredients->avg_cogs = $sum;
            $ingredients->save();
        } elseif ($this->type == 'semi_raw_ingredients') {
            RecipeSave::updateOrCreate(
                [
                    'ingredients_id' => $this->ingredient_id,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty,
                    'avg_cost' => ($this->qty * $this->avg_cost),
                ]
            );
        }

        $this->reset(['submenu', 'avg_cost', 'ingredient_id']);
        $this->emit('Popup');
    }

    public function updated($name)
    {
        $this->validateOnly($name, [
            'ingredients_name' => 'required',
            'unit_id' => 'required',
        ]);
    }

    protected $messages = [
        // Menu
        'ingredients_name.required' => 'Harap Beri Nama Bahan !',
        'unit_id.required' => 'Harap Beri Unit Satuan !',
    ];

    public function clear()
    {
        $this->reset(['name_kategori', 'kategori_id']);
    }

    public function delete($id)
    {
        if ($this->type == 'semi_raw_ingredients') {
            RecipeSave::where('akun_id', Auth::user()->akun_id)->where('id', $id)->delete();
        } elseif (is_numeric($this->type)) {
            $detail = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('bahan_id', $this->type)->count();
            if ($detail == 1) {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Ingredients Tidak Boleh Kosong !",
                ]);
            } else {
                DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('id', $id)->delete();
            }
        }
    }

    public function submit()
    {
        if ($this->type == 'semi_raw_ingredients') {

            $this->validate([
                'ingredients_name' => 'required',
                'unit_id' => 'required',
            ]);
            $resep = RecipeSave::where('akun_id', Auth::user()->akun_id)->get();

            if (count($resep) > 0) {
                $sum = RecipeSave::where('akun_id', auth()->user()->akun_id)->sum('avg_cost');

                $ingredient = ModelsIngredients::updateOrCreate(
                    [
                        'id' => $this->bahan_id,
                        'akun_id' => auth()->user()->akun_id,
                    ],
                    [
                        'ingredients_name' => $this->ingredients_name,
                        'nama_kategori' => $this->nama_kategori,
                        'unit_id' => $this->unit_id,
                        'raw_ingredients' => 1,
                        'in_stock' => $this->in_stock ?? 0,
                        'alert_at' => $this->alert_at ?? 0,
                        'avg_cogs' => $sum ?? 0,
                        'tipe' => '1',
                    ]
                );
                $data = RecipeSave::where('akun_id', auth()->user()->akun_id)->get();
                foreach ($data as $item) {
                    DetailRecipe::create(
                        [
                            'ingredients_id' => $item->ingredients_id,
                            'bahan_id' => $ingredient->id,
                            'qty' => $item->qty,
                            'avg_cost' => $item->avg_cost,
                            'akun_id' => Auth::user()->akun_id,
                        ]
                    );

                    $item->delete();
                }

                $message = $this->bahan_id ? 'Diperbarui' : 'Ditambahkan';

                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'success',
                    'message' => "Ingredients Telah $message !",
                ]);

                if ($this->type == 'semi_raw_ingredients') {

                    $this->clear();
                    $this->changemount('data');
                } elseif ($this->type == $this->bahan_id) {

                    $this->clear();
                    $this->changemount($this->type);
                }
            } else {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Harap Tambahkan Ingredients !",
                ]);
            }

        } elseif ($this->type == 'raw_ingredients') {
            $this->validate([
                'ingredients_name' => 'required',
                'unit_id' => 'required',
            ]);

            ModelsIngredients::updateOrCreate(
                [
                    'id' => $this->bahan_id,
                    'akun_id' => auth()->user()->akun_id,
                ],
                [
                    'ingredients_name' => $this->ingredients_name,
                    'nama_kategori' => $this->nama_kategori,
                    'unit_id' => $this->unit_id,
                    'raw_ingredients' => 2,
                    'in_stock' => $this->in_stock ?? 0,
                    'alert_at' => $this->alert_at ?? 0,
                    'avg_cogs' => $this->harga_beli ?? 0,
                    'tipe' => '1',
                ]
            );

            $message = $this->bahan_id ? 'Diperbarui' : 'Ditambahkan';

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Ingredients Telah $message !",
            ]);

            if ($this->type == 'raw_ingredients') {

                $this->clear();
                $this->changemount('data');
            } elseif ($this->type == $this->bahan_id) {

                $this->clear();
                $this->changemount($this->type);
            }
        } elseif (is_numeric($this->type)) {
            $this->validate([
                'ingredients_name' => 'required',
                'unit_id' => 'required',
            ]);
            $sum = DetailRecipe::where('akun_id', auth()->user()->akun_id)->where('bahan_id', $this->type)->sum('avg_cost');
            if ($this->raw_ingredients == 1) {
                ModelsIngredients::updateOrCreate(
                    [
                        'id' => $this->bahan_id,
                        'akun_id' => auth()->user()->akun_id,
                    ],
                    [
                        'ingredients_name' => $this->ingredients_name,
                        'nama_kategori' => $this->nama_kategori,
                        'unit_id' => $this->unit_id,
                        'raw_ingredients' => $this->raw_ingredients,
                        'in_stock' => $this->in_stock,
                        'alert_at' => $this->alert_at,
                        'avg_cogs' => $sum,
                        'tipe' => '1',
                    ]
                );
            } else {
                ModelsIngredients::updateOrCreate(
                    [
                        'id' => $this->bahan_id,
                        'akun_id' => auth()->user()->akun_id,
                    ],
                    [
                        'ingredients_name' => $this->ingredients_name,
                        'nama_kategori' => $this->nama_kategori,
                        'unit_id' => $this->unit_id,
                        'raw_ingredients' => 2,
                        'in_stock' => $this->in_stock,
                        'alert_at' => $this->alert_at,
                        'avg_cogs' => $this->harga_beli,
                        'tipe' => '1',
                    ]
                );
            }

            $message = $this->bahan_id ? 'Diperbarui' : 'Ditambahkan';

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Ingredients Telah $message !",
            ]);

            if ($this->type == 'raw_ingredients') {

                $this->clear();
                $this->changemount('data');
            } elseif ($this->type == $this->bahan_id) {

                $this->clear();
                $this->changemount($this->type);
            }
        }
    }

    public function updatedUnitID()
    {
        $this->unit_sat = Unit::find($this->unit_id);
    }

    public function submit_kategori()
    {
        $this->validate([
            'name_kategori' => 'required',
        ]);

        if ($this->kategori_id) {
            $data = IngredientsCategory::where('akun_id', auth()->user()->akun_id)->find($this->kategori_id);
            $kategori = ModelsIngredients::where('raw_ingredients', 2)->where('akun_id', auth()->user()->akun_id)->where('nama_kategori', $data->nama_kategori)->get();
            foreach ($kategori as $item) {
                $item->nama_kategori = $this->name_kategori;
                $item->save();
            }
        }

        IngredientsCategory::updateOrCreate(
            [
                'id' => $this->kategori_id,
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
        $result = IngredientsCategory::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->kategori_id = $result->id;
        $this->name_kategori = $result->nama_kategori;
    }

    public function delete_kategori($id)
    {
        $data = IngredientsCategory::where('akun_id', auth()->user()->akun_id)->find($id);
        $kategori = ModelsIngredients::where('raw_ingredients', 2)->where('akun_id', auth()->user()->akun_id)->where('nama_kategori', $data->nama_kategori)->get();
        $slug = IngredientsCategory::where('akun_id', auth()->user()->akun_id)->where('slug', 'uncategorized')->first();
        $cek = $slug->nama_kategori;
        foreach ($kategori as $item) {
            $item->nama_kategori = $cek;
            $item->save();
        }
        $data = IngredientsCategory::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Telah Dihapus !",
        ]);
    }

    public function render()
    {
        return view('livewire.superadmin.ingredients.ingredients',
            [
                'unit' => Unit::get(),
                'ingredients_category' => IngredientsCategory::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->whereNotIn('nama_kategori', ['Uncategorized'])
                    ->orderBy($this->sortField_kat, $this->sortAsc_kat ? 'asc' : 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'ingredients_category1' => IngredientsCategory::orderBy('id', 'asc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'ingredients' => ModelsIngredients::when($this->ingredients_ra, function ($query) {
                    $query->where('raw_ingredients', $this->ingredients_ra);
                })->when($this->name_category, function ($query) {
                    $query->where('nama_kategori', $this->name_category);
                })->search(trim($this->search))->orderBy('id', 'asc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'ingredients_raw' => ModelsIngredients::where('raw_ingredients', 2)->search(trim($this->search))->orderBy('id', 'asc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
                'resep' => RecipeSave::where('akun_id', Auth::user()->akun_id)->get(),
                'sum' => RecipeSave::where('akun_id', Auth::user()->akun_id)->sum('avg_cost'),
                'detail_recipe' => DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('bahan_id', $this->type)->get(),
                'sum_detail' => DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('bahan_id', $this->type)->sum('avg_cost'),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
