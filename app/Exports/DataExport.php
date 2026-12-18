<?php

namespace App\Exports;

use App\Models\Billing;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class DataExport implements FromQuery, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $from, $to, $akun_id;

    public function __construct($from, $to, $akun_id)
    {
        $this->from = $from;
        $this->to = $to;
        $this->akun_id = $akun_id;
    }

    public function query()
    {
        $user = Billing::query();
        $user->whereBetween('tanggal1', [$this->from, $this->to])
        ->where('akun_id', $this->akun_id);
        return $user;
    }

    public function map($user): array
    {
        return [
            $user->catatan,
            $user->tanggal,
            $user->nama_pembeli ?? '-',
            $user->email ?? '-',
            Currency_IDR($user->penghasilan),
            Currency_IDR($user->keuntungan),
            $user->tipe == 1 ? $user->discount . '%' ?? '0' : Currency_IDR($user->discount) ?? '0',
            $user->tax . '%' ?? '0',
        ];
    }

    public function headings(): array
    {
        return [
            'ID Struk',
            'Tanggal',
            'Nama Pelanggan',
            'Email Pelanggan',
            'Total Pendapatan',
            'Keuntungan',
            'Diskon',
            'Tax',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cellRange = 'A1:W1'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(12);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setBold(true);
            },
        ];
    }
}
