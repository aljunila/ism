@php
    $styleTh = "background-color: #e8e524; color: black; border: 1px solid #000; padding: 6px; font-family: Arial, sans-serif; font-size: 10px; padding: 8px 10px;";
    $styleTd = "border: 1px solid #000; padding: 6px; font-family: Arial, sans-serif; font-size: 10px; padding: 8px 10px;";
@endphp
<table border="1">
    <tr>
        <th colspan="9"><strong>LAPORAN DATA PERMINTAAN</strong></th>
    </tr>
    <tr>
        <th colspan="9"></th>
    </tr>
    <tr>
        <th style="{{$styleTh}}">Tahun</th>
        <th style="{{$styleTh}}">Bulan</th>
        <th style="{{$styleTh}}">Tanggal</th>
        <th style="{{$styleTh}}">Kapal</th>
        <th style="{{$styleTh}}">No Permintaan</th>
        <th style="{{$styleTh}}">Nama Barang</th>
        <th style="{{$styleTh}}">Bagian</th>
        <th style="{{$styleTh}}">Jumlah</th>
        <th style="{{$styleTh}}">Satuan</th>
        <th style="{{$styleTh}}">Jumlah Pembelian</th>
        <th style="{{$styleTh}}">Harga Satuan</th>
        <th style="{{$styleTh}}">Total Pembelian</th>
        <th style="{{$styleTh}}">Jumlah Realisasi</th>
        <th style="{{$styleTh}}">Tanggal Pengiriman</th>
        <th style="{{$styleTh}}">Status</th>
    </tr>
    @foreach($data as $show)
    <tr>
        <td style="{{$styleTd}}">{{ $show->tanggal ? \Carbon\Carbon::parse($show->tanggal)->format('Y') : '' }}</td>
        <td style="{{$styleTd}}">{{ $show->tanggal ? \Carbon\Carbon::parse($show->tanggal)->format('M') : '' }}</td>
        <td style="{{$styleTd}}">{{ $show->tanggal ? \Carbon\Carbon::parse($show->tanggal)->format('d-m-Y') : '' }}</td>
        <td style="{{$styleTd}}">{{ $show->kapal }}</td>
        <td style="{{$styleTd}}">{{ $show->nomor }}</td>
        <td style="{{$styleTd}}">{{ $show->barang }} @if($show->kode) ({{$show->kode}}) @endif</td>
        <td style="{{$styleTd}}">@if($show->bagian==1) DECK @elseif($show->bagian==2) MESIN @elseif($show->bagian==3) KELISTRIKAN @else ALAT KEBERSIHAN @endif</td>
        <td style="{{$styleTd}}">{{ $show->jumlah }}</td>
        <td style="{{$styleTd}}">{{ $show->satuan }}</td>
        <td style="{{$styleTd}}">{{ $show->jml_beli }}</td>
        <td style="{{$styleTd}}">{{ $show->price }}</td>
        <td style="{{$styleTd}}">{{ $show->amount }}</td>
        <td style="{{$styleTd}}">{{ $show->jml_kirim }}</td>
        <td style="{{$styleTd}}">{{ $show->tgl_kirim ? \Carbon\Carbon::parse($show->tgl_kirim)->format('d-m-Y') : '' }}</td>
        <td style="{{$styleTd}}">@if($show->flow_stage == 'logistik') Permintaan dibuat @else {{$show->flow_stage}} @endif</td>
    </tr>
    @endforeach
</table>