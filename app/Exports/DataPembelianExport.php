<?php

namespace App\Exports;

use App\Models\Detailbuy;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class DataPembelianExport implements FromQuery, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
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
        $user = Detailbuy::query();
        $user->whereBetween('tanggal1', [$this->from, $this->to])
        ->where('akun_id', $this->akun_id);
        return $user;
    }

    public function map($user): array
    {
        return [
            $user->catatan,
            $user->tanggal,
            $user->supplier->nama_lengkap ?? '-',
            $user->supplier->email ?? '-',
            Currency_IDR($user->nominal),
            Currency_IDR($user->bayar),
        ];
    }

    public function headings(): array
    {
        return [
            'ID Struk',
            'Tanggal',
            'Nama Supplier',
            'Email',
            'Total Tagihan',
            'Yang Dibayarkan',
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
