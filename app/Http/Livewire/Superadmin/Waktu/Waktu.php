<?php

namespace App\Http\Livewire\Superadmin\Waktu;

use App\Models\Time;
use Livewire\Component;

class Waktu extends Component
{
    public $senin, $buka_senin, $tutup_senin;
    public $selasa, $buka_selasa, $tutup_selasa;
    public $rabu, $buka_rabu, $tutup_rabu;
    public $kamis, $buka_kamis, $tutup_kamis;
    public $jumat, $buka_jumat, $tutup_jumat;
    public $sabtu, $buka_sabtu, $tutup_sabtu;
    public $minggu, $buka_minggu, $tutup_minggu;

    public function mount()
    {

        if (auth()->user()->role == 'super_admin') {
            $Senin = Time::where('akun_id', auth()->user()->akun_id)->where('hari', 'Senin')->first();
            if ($Senin) {
                $this->senin = $Senin->buka;
                $this->buka_senin = $Senin->jam_buka;
                $this->tutup_senin = $Senin->jam_tutup;
            }

            $Selasa = Time::where('akun_id', auth()->user()->akun_id)->where('hari', 'Selasa')->first();
            if ($Selasa) {
                $this->selasa = $Selasa->buka;
                $this->buka_selasa = $Selasa->jam_buka;
                $this->tutup_selasa = $Selasa->jam_tutup;
            }

            $Rabu = Time::where('akun_id', auth()->user()->akun_id)->where('hari', 'Rabu')->first();
            if ($Rabu) {
                $this->rabu = $Rabu->buka;
                $this->buka_rabu = $Rabu->jam_buka;
                $this->tutup_rabu = $Rabu->jam_tutup;
            }

            $Kamis = Time::where('akun_id', auth()->user()->akun_id)->where('hari', 'Kamis')->first();
            if ($Kamis) {
                $this->kamis = $Kamis->buka;
                $this->buka_kamis = $Kamis->jam_buka;
                $this->tutup_kamis = $Kamis->jam_tutup;
            }

            $Jumat = Time::where('akun_id', auth()->user()->akun_id)->where('hari', "Jum'at")->first();
            if ($Jumat) {
                $this->jumat = $Jumat->buka;
                $this->buka_jumat = $Jumat->jam_buka;
                $this->tutup_jumat = $Jumat->jam_tutup;
            }

            $Sabtu = Time::where('akun_id', auth()->user()->akun_id)->where('hari', 'Sabtu')->first();
            if ($Sabtu) {
                $this->sabtu = $Sabtu->buka;
                $this->buka_sabtu = $Sabtu->jam_buka;
                $this->tutup_sabtu = $Sabtu->jam_tutup;
            }

            $Minggu = Time::where('akun_id', auth()->user()->akun_id)->where('hari', 'Minggu')->first();
            if ($Minggu) {
                $this->minggu = $Minggu->buka;
                $this->buka_minggu = $Minggu->jam_buka;
                $this->tutup_minggu = $Minggu->jam_tutup;
            }
        } else {
            return abort(404);
        }
    }

    public function updatedSenin()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Senin',
            ],
            [
                'buka' => $this->senin,
                'hari' => 'Senin',
            ],
        );
    }

    public function updatedBukaSenin()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Senin',
            ],
            [
                'jam_buka' => $this->buka_senin,
            ],
        );
    }

    public function updatedTutupSenin()
    {
        if ($this->buka_senin >= $this->tutup_senin) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Jam Tutup Harus Lebih Dari Jam Buka !",
            ]);
        } elseif ($this->buka_senin < $this->tutup_senin) {
            Time::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                    'hari' => 'Senin',
                ],
                [
                    'jam_tutup' => $this->tutup_senin,
                ],
            );
        }
    }

    public function updatedSelasa()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Selasa',
            ],
            [
                'buka' => $this->selasa,
                'hari' => 'Selasa',
            ],
        );
    }

    public function updatedBukaSelasa()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Selasa',
            ],
            [
                'jam_buka' => $this->buka_selasa,
            ],
        );
    }

    public function updatedTutupSelasa()
    {
        if ($this->buka_selasa >= $this->tutup_selasa) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Jam Tutup Harus Lebih Dari Jam Buka !",
            ]);
        } elseif ($this->buka_selasa < $this->tutup_selasa) {
            Time::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                    'hari' => 'Senin',
                ],
                [
                    'jam_tutup' => $this->tutup_selasa,
                ],
            );
        }
    }

    public function updatedRabu()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Rabu',
            ],
            [
                'buka' => $this->rabu,
                'hari' => 'Rabu',
            ],
        );
    }

    public function updatedBukaRabu()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Rabu',
            ],
            [
                'jam_buka' => $this->buka_rabu,
            ],
        );
    }

    public function updatedTutupRabu()
    {
        if ($this->buka_rabu >= $this->tutup_rabu) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Jam Tutup Harus Lebih Dari Jam Buka !",
            ]);
        } elseif ($this->buka_rabu < $this->tutup_rabu) {
            Time::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                    'hari' => 'Senin',
                ],
                [
                    'jam_tutup' => $this->tutup_rabu,
                ],
            );
        }
    }

    public function updatedKamis()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Kamis',
            ],
            [
                'buka' => $this->kamis,
                'hari' => 'Kamis',
            ],
        );

    }

    public function updatedBukaKamis()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Kamis',
            ],
            [
                'jam_buka' => $this->buka_kamis,
            ],
        );
    }

    public function updatedTutupKamis()
    {
        if ($this->buka_kamis >= $this->tutup_kamis) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Jam Tutup Harus Lebih Dari Jam Buka !",
            ]);
        } elseif ($this->buka_kamis < $this->tutup_kamis) {
            Time::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                    'hari' => 'Senin',
                ],
                [
                    'jam_tutup' => $this->tutup_kamis,
                ],
            );
        }
    }

    public function updatedJumat()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => "Jum'at",
            ],
            [
                'buka' => $this->jumat,
                'hari' => "Jum'at",
            ],
        );
    }

    public function updatedBukaJumat()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => "Jum'at",
            ],
            [
                'jam_buka' => $this->buka_jumat,
            ],
        );
    }

    public function updatedTutupJumat()
    {
        if ($this->buka_jumat >= $this->tutup_jumat) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Jam Tutup Harus Lebih Dari Jam Buka !",
            ]);
        } elseif ($this->buka_jumat < $this->tutup_jumat) {
            Time::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                    'hari' => 'Senin',
                ],
                [
                    'jam_tutup' => $this->tutup_jumat,
                ],
            );
        }
    }

    public function updatedSabtu()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Sabtu',
            ],
            [
                'buka' => $this->sabtu,
                'hari' => 'Sabtu',
            ],
        );
    }

    public function updatedBukaSabtu()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Sabtu',
            ],
            [
                'jam_buka' => $this->buka_sabtu,
            ],
        );
    }

    public function updatedTutupSabtu()
    {
        if ($this->buka_sabtu >= $this->tutup_sabtu) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Jam Tutup Harus Lebih Dari Jam Buka !",
            ]);
        } elseif ($this->buka_sabtu < $this->tutup_sabtu) {
            Time::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                    'hari' => 'Senin',
                ],
                [
                    'jam_tutup' => $this->tutup_sabtu,
                ],
            );
        }
    }

    public function updatedMinggu()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Minggu',
            ],
            [
                'buka' => $this->minggu,
                'hari' => 'Minggu',
            ],
        );
    }

    public function updatedBukaMinggu()
    {
        Time::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
                'hari' => 'Minggu',
            ],
            [
                'jam_buka' => $this->buka_minggu,
            ],
        );
    }

    public function updatedTutupMinggu()
    {
        if ($this->buka_minggu >= $this->tutup_minggu) {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Jam Tutup Harus Lebih Dari Jam Buka !",
            ]);
        } elseif ($this->buka_minggu < $this->tutup_minggu) {
            Time::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                    'hari' => 'Senin',
                ],
                [
                    'jam_tutup' => $this->tutup_minggu,
                ],
            );
        }
    }

    public function render()
    {
        return view('livewire.superadmin.waktu.waktu')
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
