
@php
    $styleTh = "border:1px solid #000;padding:5px;font-family:Arial;font-size:10px;text-align:center;font-weight:bold;";
    $styleTd = "border:1px solid #000;padding:5px;font-family:Arial;font-size:10px;text-align:right;";

    // Warna setiap kapal
    $warnaKapal = [
        '#FFB900',
        '#FFFF00',
        '#92D050',
        '#00B0F0',
        '#D9E1F2',
        '#F4B084',
        '#C9B1E8',
    ];

    $jumlahKolom = 1;

    foreach ($dataKapal as $kp) {
        $jumlahKolom += count($kp['barang']);
    }
@endphp

<table border="1">
    {{-- JUDUL --}}
    <tr>
        <th colspan="{{ $jumlahKolom }}"
            style="{{ $styleTh }}background-color:#FFFFFF;font-size:14px;">
            LAPORAN STOK DAN PEMAKAIAN OLI {{ strtoupper($namaBulan) }}
        </th>
    </tr>

    {{-- HEADER NAMA KAPAL --}}
    <tr>
        <th style="{{ $styleTh }}background-color:#FFFFFF;"></th>

        @foreach($dataKapal as $index => $kp)
            <th colspan="{{ count($kp['barang']) }}"
                style="{{ $styleTh }}background-color:{{ $warnaKapal[$index % count($warnaKapal)] }};">
                {{ strtoupper($kp['nama']) }}
            </th>
        @endforeach
    </tr>

    {{-- HEADER JENIS OLI --}}
    <tr>
        <th style="{{ $styleTh }}background-color:#FFFFFF;">
            JENIS OLI
        </th>

        @foreach($dataKapal as $index => $kp)
            @foreach($kp['barang'] as $br)
                <th style="{{ $styleTh }}background-color:{{ $warnaKapal[$index % count($warnaKapal)] }};">
                    {{ $br['nama'] }}
                </th>
            @endforeach
        @endforeach
    </tr>

    {{-- SISA BULAN LALU --}}
    <tr>
        <th style="{{ $styleTh }}background-color:#FFFFFF;text-align:left;">
            SISA BULAN LALU
        </th>

        @foreach($dataKapal as $kp)
            @foreach($kp['barang'] as $br)
                <td style="{{ $styleTd }}">
                    {{ $br['saldo_awal'] }}
                </td>
            @endforeach
        @endforeach
    </tr>

    {{-- PENAMBAHAN --}}
    <tr>
        <th style="{{ $styleTh }}background-color:#FFFFFF;text-align:left;">
            PENAMBAHAN
        </th>

        @foreach($dataKapal as $kp)
            @foreach($kp['barang'] as $br)
                <td style="{{ $styleTd }}">
                    {{ $br['penambahan'] }}
                </td>
            @endforeach
        @endforeach
    </tr>

    {{-- PEMAKAIAN --}}
    <tr>
        <th colspan="{{ $jumlahKolom }}"
            style="{{ $styleTh }}background-color:#FFFFFF;text-align:left;">
            PEMAKAIAN
        </th>
    </tr>

    {{-- DATA PEMAKAIAN HARIAN --}}
    @foreach($tanggalList as $tanggal)
        <tr>
            <td style="{{ $styleTd }}text-align:left;">
                {{ \Carbon\Carbon::parse($tanggal)->format('j-M-y') }}
            </td>

            @foreach($dataKapal as $kp)
                @foreach($kp['barang'] as $br)
                    <td style="{{ $styleTd }}">
                        {{ $br['pemakaian'][$tanggal] ?: '' }}
                    </td>
                @endforeach
            @endforeach
        </tr>
    @endforeach

    {{-- TOTAL PEMAKAIAN --}}
    <tr>
        <th style="{{ $styleTh }}background-color:#F4CCCC;text-align:left;">
            TOTAL PEMAKAIAN
        </th>

        @foreach($dataKapal as $kp)
            @foreach($kp['barang'] as $br)
                <th style="{{ $styleTh }}background-color:#F4CCCC;">
                    {{ $br['total_pakai'] }}
                </th>
            @endforeach
        @endforeach
    </tr>

    {{-- SALDO AKHIR --}}
    <tr>
        <th style="{{ $styleTh }}background-color:#F4CCCC;text-align:left;">
            SALDO AKHIR
        </th>

        @foreach($dataKapal as $kp)
            @foreach($kp['barang'] as $br)
                <th style="{{ $styleTh }}background-color:#F4CCCC;">
                    {{ $br['saldo_akhir'] }}
                </th>
            @endforeach
        @endforeach
    </tr>
</table>
