<table>
    <thead>
        <tr>
            <th colspan="4" align="center">
                <b>
                    Laporan Data Arus Stok {{ $from }} - {{ $to }}
                </b>
            </th>
        </tr>
        <tr>
            <th align="center">Kode</th>
            <th align="center">Nama Menu</th>
            <th align="center">Masuk</th>
            <th align="center">Kurang</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($billing as $item)
            <tr>
                <td align="center">
                    {{ $item->kode ?? '' }}
                </td>
                <td align="center">
                    {{ $item->nama_menu ?? '' }}
                </td>
                <td align="center">
                    {{ $item->masuk ?? '0' }}
                </td>
                <td align="center">
                    {{ $item->kurang ?? '0' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
