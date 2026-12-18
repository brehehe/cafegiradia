<table>
    <thead>
        <tr>
            <th colspan="4" align="center"><b>
                    Data Dari Tanggal
                    @if (!empty($from) && !empty($to))
                        {{ $from }} - {{ $to }}
                    @elseif (!empty($year))
                        {{ $year }}
                    @endif
                </b></th>
        </tr>
        <tr>
            <th align="center">Tanggal</th>
            <th align="center">Jumlah Transaksi</th>
            <th align="center">Pendapatan</th>
            <th align="center">Keuntungan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transaksi as $item)
            <tr>
                <td align="center">
                    {{ $item->created_at->isoFormat('dddd, D MMMM Y') }}
                </td>
                <td align="center">
                    {{ $item->jumlah }}
                </td>
                <td align="center">
                    {{ Currency_IDR($item->total) }}
                </td>
                <td align="center">
                    {{ Currency_IDR($item->hpp) }}
                </td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th align="center"><b>Total</b></th>
            <th align="center">{{ $jumlah }}</th>
            <th align="center">{{ Currency_IDR($total) }}</th>
            <th align="center">{{ Currency_IDR($hpp) }}</th>
        </tr>
    </tfoot>
</table>
