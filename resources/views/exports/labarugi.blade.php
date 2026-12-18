<table>
    <thead>
        <tr>
            <th colspan="4" align="center">
                <b>
                    Laporan Data Laba Rugi {{ $from }} - {{ $to }}
                </b>
            </th>
        </tr>
        <tr>
            <th align="center">Tanggal</th>
            <th align="center">Kategori</th>
            <th align="center">ID Struk</th>
            <th align="center">Nominal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($billing as $item)
            <tr>
                <td align="center">
                    {{ $item->created_at->isoFormat('dddd, D MMMM Y') }}
                </td>
                <td align="center">
                    Penjualan
                </td>
                <td align="center">
                    {{ $item->catatan }}
                </td>
                <td align="center">
                    {{ Currency_IDR($item->nominal) }}
                </td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th align="center"><b>Pemasukan</b></th>
            <th align="center">{{ Currency_IDR($nominal) }}</th>
            <th align="center"><b>Pengeluaran</b></th>
            <th align="center">{{ Currency_IDR($hpp) }}</th>
        </tr>
        <tr>
            <th align="center"><b>Pemasukan Lain</b></th>
            <th align="center">{{ Currency_IDR(0) }}</th>
            <th align="center"><b>Pengeluaran Lain</b></th>
            <th align="center">{{ Currency_IDR(0) }}</th>
        </tr>
        <tr>
            <th align="center"><b>Total Pemasukan</b></th>
            <th align="center">{{ Currency_IDR($nominal) }}</th>
            <th align="center"><b>Total Pengeluaran</b></th>
            <th align="center">{{ Currency_IDR($hpp) }}</th>
        </tr>
        <tr>
            <th align="center" colspan="3"><b>Laba Bersih</b></th>
            <th align="center">{{ Currency_IDR($nominal - $hpp) }}</th>
        </tr>
    </tfoot>
</table>
