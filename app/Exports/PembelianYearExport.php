<?php

namespace App\Exports;

use App\Models\Detailbuy;
use Log;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromCollection;

class PembelianYearExport implements FromQuery, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $year, $akun_id;

    function __construct($year, $akun_id)
    {
        $this->year = $year;
        $this->akun_id = $akun_id;
    }

    public function query()
    {
        $user = Detailbuy::query();
        $user->where('akun_id', $this->akun_id)->where('tahun', $this->year);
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
            'Tunai'
        ];
    }

    public function headings(): array
    {
        return [
            'ID Struk',
            'Tanggal',
            'Nama Supplier',
            'Email',
            'Total Pengeluaran',
            'Tipe Pembayaran',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:W1'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(12);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setBold(true);
            },
        ];
    }
}
