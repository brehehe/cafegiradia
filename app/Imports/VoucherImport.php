<?php

namespace App\Imports;

use App\Models\Voucher;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class VoucherImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    public function model(array $row)
    {
        if (!empty($row['login'])) {
            return new Voucher([
                'login'         => $row['login'],
                'password'      => $row['password'],
                'plan'          => $row['plan'],
                'validity'      => $row['validity'],
                'expired'       => $row['expired'],
                'bandwidth'     => $row['bandwidth'],
                'price'         => $row['price'],
                'sellerfee'     => $row['sellerfee'],
                'type'          => $row['type'],
                'created'       => $row['created'],
                'tipe'          => '1',
                'akun_id'       => auth()->user()->akun_id
            ]);
        }
    }
}
