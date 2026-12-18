<?php

namespace App\Http\Livewire\Superadmin\Ingredients;

use App\Models\DetailRecipe;
use App\Models\Ingredients;
use App\Models\Menu;
use App\Models\Recipe as ModelsRecipe;
use App\Models\RecipeSave;
use App\Models\Submenu;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Recipe extends Component
{
    use WithPagination;
    public $type, $menu_id, $submenu_id, $submenu, $avg_cost;
    public $qty, $ingredient_id, $data_id;
    public $edit, $qty_edit, $resep_id, $opsi_variant;
    public $perPage = 10, $search;

    public function changemount($type)
    {
        $this->mount($type);
        if ($type == 'data') {
            $this->reset(['menu_id', 'submenu_id', 'submenu', 'avg_cost', 'qty', 'ingredient_id', 'data_id', 'edit', 'qty_edit', 'resep_id', 'opsi_variant']);
        }
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
            if ($type == 'tambah') {
                $data = RecipeSave::where('akun_id', auth()->user()->akun_id)->get();
                foreach ($data as $item) {
                    $item->delete();
                }
            } elseif (is_numeric($type)) {
                $recipe = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->find($type);
                $this->resep_id = $recipe->id;
                $this->menu_id = $recipe->menu_id;
                $this->submenu_id = $recipe->submenu_id;

                $opsi = Menu::where('delete', 1)->where('akun_id', Auth::user()->akun_id)->find($recipe->menu_id);
                if ($opsi) {
                    $this->opsi_variant = $opsi->opsi_variant;
                }
            } else {

            }
        } else {
            return abort(404);
        }
    }

    public function delete_recipe($id)
    {
        $data = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->find($id);
        $menu = Menu::where('delete', 1)->where('akun_id', Auth::user()->akun_id)->find($data->menu_id);
        if ($menu->opsi_variant == 0) {
            if ($data) {
                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $data->menu_id)->first();
                $avg_cost->avg_cost_ingridients = null;
                $avg_cost->save();

                $data->delete();

                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'success',
                    'message' => "Delete Resep Berhasi !",
                ]);
            }
        } else {

            if ($data) {
                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $data->menu_id)->where('id', $data->submenu_id)->first();
                $avg_cost->avg_cost_ingridients = null;
                $avg_cost->save();

                $data->delete();

                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'success',
                    'message' => "Delete Resep Berhasi !",
                ]);
            }
        }

    }

    public function updatedSubmenuID()
    {
        if ($this->type == 'tambah') {
            $opsi = Menu::where('delete', 1)->where('akun_id', Auth::user()->akun_id)->find($this->menu_id);
            if ($opsi) {
                if ($opsi->opsi_variant == '0') {
                    $this->reset(['submenu_id']);
                    $this->opsi_variant = $opsi->opsi_variant;
                    $cek_resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                    if ($cek_resep) {
                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'warning',
                            'message' => "Resep Telah Tersedia !",
                        ]);

                        $this->reset(['menu_id']);
                    }
                } else {
                    $this->opsi_variant = $opsi->opsi_variant;

                    $cek_resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('submenu_id', $this->submenu_id)->first();
                    if ($cek_resep) {
                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'warning',
                            'message' => "Resep Telah Tersedia !",
                        ]);

                        $this->reset(['submenu_id']);
                    }
                }
            }
        } elseif (is_numeric($this->type)) {
            $opsi = Menu::where('delete', 1)->where('akun_id', Auth::user()->akun_id)->find($this->menu_id);
            if ($opsi) {
                $this->opsi_variant = $opsi->opsi_variant;
            }
        }
    }

    public function updatedMenuID()
    {
        if ($this->type == 'tambah') {
            $opsi = Menu::where('delete', 1)->where('akun_id', Auth::user()->akun_id)->find($this->menu_id);
            if ($opsi) {
                if ($opsi->opsi_variant == '0') {
                    $this->reset(['submenu_id']);
                    $this->opsi_variant = $opsi->opsi_variant;
                    $cek_resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                    if ($cek_resep) {
                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'warning',
                            'message' => "Resep Telah Tersedia !",
                        ]);

                        $this->reset(['menu_id']);
                    } else {
                        $sub = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                        $this->submenu_id = $sub->id;
                    }
                } else {
                    $this->opsi_variant = $opsi->opsi_variant;
                }
            }
        } elseif (is_numeric($this->type)) {
            $opsi = Menu::where('delete', 1)->where('akun_id', Auth::user()->akun_id)->find($this->menu_id);
            if ($opsi) {
                $this->opsi_variant = $opsi->opsi_variant;
            }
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

    public function resetinField()
    {
        $this->reset(['edit']);
    }

    public function delete($id)
    {
        if ($this->type == 'tambah') {
            RecipeSave::where('akun_id', Auth::user()->akun_id)->where('id', $id)->delete();
        } elseif (is_numeric($this->type)) {
            $detail = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->type)->count();
            if ($detail == 1) {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Ingredients Tidak Boleh Kosong !",
                ]);
            } else {
                DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('id', $id)->delete();

                $data = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $this->type)->sum('avg_cost');
                if ($this->opsi_variant == 0) {
                    $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                    $avg_cost->avg_cost_ingridients = $data ?? null;
                    $avg_cost->save();
                } else {
                    $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('id', $this->submenu_id)->first();
                    $avg_cost->avg_cost_ingridients = $data ?? null;
                    $avg_cost->save();
                }
            }
        }
    }

    public function sub_id($id)
    {
        $this->submenu = Ingredients::where('akun_id', auth()->user()->akun_id)->find($id);
        $submenu = Ingredients::where('akun_id', auth()->user()->akun_id)->find($id);
        if ($submenu) {
            if (is_numeric($this->type)) {
                $Recipe = DetailRecipe::where('akun_id', auth()->user()->akun_id)->where('ingredients_id', $submenu->id)->where('recipe_id', $this->type)->first();
                $this->avg_cost = $submenu->avg_cogs;
                $this->ingredient_id = $submenu->id;
                $this->resep_id = $Recipe->recipe_id ?? '';
                $this->qty = $Recipe->qty ?? '';
            } elseif ($this->type == 'tambah') {
                $Recipe = RecipeSave::where('akun_id', auth()->user()->akun_id)->where('ingredients_id', $submenu->id)->first();
                $this->avg_cost = $submenu->avg_cogs;
                $this->ingredient_id = $submenu->id;
                $this->qty = $Recipe->qty ?? '';
            }
        }
    }

    public function updated($name)
    {
        if ($this->opsi_variant == 0) {
            $this->validateOnly($name, [
                'menu_id' => 'required',
            ]);
        } else {
            $this->validateOnly($name, [
                'menu_id' => 'required',
                'submenu_id' => 'required',
            ]);
        }
    }

    public function edit_resep($id)
    {
        if ($this->type == 'tambah') {
            $this->edit = $id;

            $recipe = RecipeSave::where('akun_id', Auth::user()->akun_id)->find($id);
            $this->qty_edit = $recipe->qty;
            $this->data_id = $id;
            $submenu = Ingredients::where('akun_id', auth()->user()->akun_id)->find($recipe->ingredients_id);
            $this->avg_cost = $submenu->avg_cogs;
        } elseif (is_numeric($this->type)) {
            $this->edit = $id;

            $recipe = DetailRecipe::where('akun_id', Auth::user()->akun_id)->find($id);
            $this->qty_edit = $recipe->qty;
            $this->data_id = $id;
            $this->resep_id = $recipe->recipe_id;
            $submenu = Ingredients::where('akun_id', auth()->user()->akun_id)->find($recipe->ingredients_id);
            $this->avg_cost = $submenu->avg_cogs;
        }

    }

    public function update_resep()
    {
        if ($this->type == 'tambah') {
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
                    'recipe_id' => $this->type,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty_edit,
                    'avg_cost' => ($this->qty_edit * $this->avg_cost),
                ]
            );

            $data = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $this->type)->sum('avg_cost');
            if ($this->opsi_variant == 0) {
                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                $avg_cost->avg_cost_ingridients = $data;
                $avg_cost->save();
            } else {
                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('id', $this->submenu_id)->first();
                $avg_cost->avg_cost_ingridients = $data;
                $avg_cost->save();
            }

            $this->edit = null;
            $this->reset(['qty_edit']);
        }
    }

    public function updatedQtyEdit()
    {
        if ($this->type == 'tambah') {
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
                    'recipe_id' => $this->resep_id,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty_edit,
                    'avg_cost' => ($this->qty_edit * $this->avg_cost),
                ]
            );

            $data = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $this->type)->sum('avg_cost');
            if ($this->opsi_variant == 0) {
                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                $avg_cost->avg_cost_ingridients = $data;
                $avg_cost->save();
            } else {
                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('id', $this->submenu_id)->first();
                $avg_cost->avg_cost_ingridients = $data;
                $avg_cost->save();
            }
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
                    'recipe_id' => $this->type,
                    'akun_id' => Auth::user()->akun_id,
                ], [
                    'qty' => $this->qty,
                    'avg_cost' => ($this->qty * $this->avg_cost),
                ]
            );

            $data = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $this->type)->sum('avg_cost');
            if ($this->opsi_variant == 0) {
                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                $avg_cost->avg_cost_ingridients = $data;
                $avg_cost->save();
            } else {
                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('submenu_id', $this->submenu_id)->first();
                $avg_cost->avg_cost_ingridients = $data;
                $avg_cost->save();
            }
        } elseif ($this->type == 'tambah') {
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

    public function submit()
    {
        if ($this->type == 'tambah') {
            if ($this->opsi_variant == 0) {
                $cek_resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                if ($cek_resep) {
                    $this->dispatchBrowserEvent('alert', [
                        'timer' => 3000,
                        'type' => 'warning',
                        'message' => "Resep Telah Tersedia !",
                    ]);
                } else {
                    $cek = ModelsRecipe::where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->menu_id)->first();
                    if (!$cek) {
                        $resep = RecipeSave::where('akun_id', Auth::user()->akun_id)->get();

                        if ($this->opsi_variant == 0) {
                            $this->validate(
                                [
                                    'menu_id' => 'required',
                                ]
                            );
                        }
                        if (count($resep) > 0) {
                            $recipe = ModelsRecipe::updateOrCreate(
                                [
                                    'id' => $this->resep_id,
                                    'akun_id' => Auth::user()->akun_id,
                                ],
                                [
                                    'menu_id' => $this->menu_id,
                                    'submenu_id' => $this->submenu_id,
                                ]
                            );

                            $data = RecipeSave::where('akun_id', auth()->user()->akun_id)->get();
                            foreach ($data as $item) {
                                DetailRecipe::create(
                                    [
                                        'ingredients_id' => $item->ingredients_id,
                                        'recipe_id' => $recipe->id,
                                        'qty' => $item->qty,
                                        'avg_cost' => $item->avg_cost,
                                        'akun_id' => Auth::user()->akun_id,
                                    ]
                                );

                                $item->delete();
                            }

                            if ($this->opsi_variant == 0) {
                                $resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                                $sum = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $resep->id)->sum('avg_cost');
                                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                                $avg_cost->avg_cost_ingridients = $sum;
                                $avg_cost->save();
                            }

                            $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

                            $this->dispatchBrowserEvent('alert', [
                                'timer' => 3000,
                                'type' => 'success',
                                'message' => "Resep Telah $message !",
                            ]);

                            if ($this->type == 'tambah') {

                                $this->reset(['menu_id', 'submenu_id', 'data_id']);
                                $this->changemount('data');
                            }

                        } else {
                            $this->dispatchBrowserEvent('alert', [
                                'timer' => 3000,
                                'type' => 'warning',
                                'message' => "Harap Tambahkan Ingredients !",
                            ]);
                        }
                    } else {
                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'warning',
                            'message' => "Resep Telah Tersedia !",
                        ]);
                    }
                }
            } else {
                $cek_resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('submenu_id', $this->submenu_id)->first();
                if ($cek_resep) {
                    $this->dispatchBrowserEvent('alert', [
                        'timer' => 3000,
                        'type' => 'warning',
                        'message' => "Resep Telah Tersedia !",
                    ]);
                } else {
                    $cek = ModelsRecipe::where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->menu_id)->where('submenu_id', $this->submenu_id)->first();
                    if (!$cek) {
                        $resep = RecipeSave::where('akun_id', Auth::user()->akun_id)->get();

                        if ($this->opsi_variant == 1) {
                            $this->validate(
                                [
                                    'menu_id' => 'required',
                                    'submenu_id' => 'required',
                                ]
                            );
                        }
                        if (count($resep) > 0) {
                            $recipe = ModelsRecipe::updateOrCreate(
                                [
                                    'id' => $this->resep_id,
                                    'akun_id' => Auth::user()->akun_id,
                                ],
                                [
                                    'menu_id' => $this->menu_id,
                                    'submenu_id' => $this->submenu_id,
                                ]
                            );

                            $data = RecipeSave::where('akun_id', auth()->user()->akun_id)->get();
                            foreach ($data as $item) {
                                DetailRecipe::create(
                                    [
                                        'ingredients_id' => $item->ingredients_id,
                                        'recipe_id' => $recipe->id,
                                        'qty' => $item->qty,
                                        'avg_cost' => $item->avg_cost,
                                        'akun_id' => Auth::user()->akun_id,
                                    ]
                                );

                                $item->delete();
                            }

                            if ($this->opsi_variant == 1) {
                                $resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('submenu_id', $this->submenu_id)->first();
                                $sum = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $resep->id)->sum('avg_cost');
                                $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('id', $this->submenu_id)->first();
                                $avg_cost->avg_cost_ingridients = $sum;
                                $avg_cost->save();
                            }

                            $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

                            $this->dispatchBrowserEvent('alert', [
                                'timer' => 3000,
                                'type' => 'success',
                                'message' => "Resep Telah $message !",
                            ]);

                            if ($this->type == 'tambah') {

                                $this->reset(['menu_id', 'submenu_id', 'data_id']);
                                $this->changemount('data');
                            }

                        } else {
                            $this->dispatchBrowserEvent('alert', [
                                'timer' => 3000,
                                'type' => 'warning',
                                'message' => "Harap Tambahkan Ingredients !",
                            ]);
                        }
                    } else {
                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'warning',
                            'message' => "Resep Telah Tersedia !",
                        ]);
                    }
                }
            }

        } elseif (is_numeric($this->type)) {
            if ($this->opsi_variant == 0) {
                $resep = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $this->type)->get();

                if (count($resep) > 0) {
                    $cek = ModelsRecipe::where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->menu_id)->first();
                    if (!$cek) {
                        $this->validate(
                            [
                                'menu_id' => 'required',
                            ]
                        );

                        $recipe = ModelsRecipe::updateOrCreate(
                            [
                                'id' => $this->resep_id,
                                'akun_id' => Auth::user()->akun_id,
                            ],
                            [
                                'menu_id' => $this->menu_id,
                                'submenu_id' => $this->submenu_id,
                            ]
                        );

                        $resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                        $sum = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $resep->id)->sum('avg_cost');
                        $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->first();
                        $avg_cost->avg_cost_ingridients = $sum;
                        $avg_cost->save();

                        $message = 'Diperbarui';

                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'success',
                            'message' => "Resep Telah $message !",
                        ]);

                        if ($this->type == 'tambah') {

                            $this->reset(['menu_id', 'submenu_id', 'data_id']);
                            $this->changemount('data');
                        } elseif ($this->type == $this->data_id) {

                            $this->clear();
                            $this->changemount($this->type);
                        }
                    } else {
                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'success',
                            'message' => "Resep Telah Dirubah !",
                        ]);
                    }
                } else {
                    $this->dispatchBrowserEvent('alert', [
                        'timer' => 3000,
                        'type' => 'warning',
                        'message' => "Harap Tambahkan Ingredients !",
                    ]);
                }
            } else {
                $resep = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $this->type)->get();

                if (count($resep) > 0) {
                    $cek = ModelsRecipe::where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->menu_id)->where('submenu_id', $this->submenu_id)->first();
                    if (!$cek) {
                        $this->validate(
                            [
                                'menu_id' => 'required',
                                'submenu_id' => 'required',
                            ]
                        );

                        $recipe = ModelsRecipe::updateOrCreate(
                            [
                                'id' => $this->resep_id,
                                'akun_id' => Auth::user()->akun_id,
                            ],
                            [
                                'menu_id' => $this->menu_id,
                                'submenu_id' => $this->submenu_id ?? null,
                            ]
                        );

                        $resep = ModelsRecipe::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('submenu_id', $this->submenu_id)->first();
                        $sum = DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $resep->id)->sum('avg_cost');
                        $avg_cost = Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->where('id', $this->submenu_id)->first();
                        $avg_cost->avg_cost_ingridients = $sum;
                        $avg_cost->save();

                        $message = 'Diperbarui';

                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'success',
                            'message' => "Resep Telah $message !",
                        ]);

                        if ($this->type == 'tambah') {

                            $this->reset(['menu_id', 'submenu_id', 'data_id']);
                            $this->changemount('data');
                        } elseif ($this->type == $this->data_id) {

                            $this->clear();
                            $this->changemount($this->type);
                        }
                    } else {
                        $this->dispatchBrowserEvent('alert', [
                            'timer' => 3000,
                            'type' => 'success',
                            'message' => "Resep Telah dirubah !",
                        ]);
                    }
                } else {
                    $this->dispatchBrowserEvent('alert', [
                        'timer' => 3000,
                        'type' => 'warning',
                        'message' => "Harap Tambahkan Ingredients !",
                    ]);
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.superadmin.ingredients.recipe',
            [
                'menu' => Menu::where('delete', 1)->where('akun_id', Auth::user()->akun_id)->get(),
                'ingredients' => Ingredients::search(trim($this->search))->where('akun_id', Auth::user()->akun_id)->get(),
                'submenu1' => Submenu::where('akun_id', Auth::user()->akun_id)->where('menu_id', $this->menu_id)->get(),
                'recipe' => ModelsRecipe::search(trim($this->search))->where('akun_id', Auth::user()->akun_id)->paginate($this->perPage),
                'resep' => RecipeSave::where('akun_id', Auth::user()->akun_id)->get(),
                'sum' => RecipeSave::where('akun_id', Auth::user()->akun_id)->sum('avg_cost'),
                'detail_recipe' => DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $this->type)->get(),
                'sum_detail' => DetailRecipe::where('akun_id', Auth::user()->akun_id)->where('recipe_id', $this->type)->sum('avg_cost'),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
