<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LapOliExport implements FromView
{
    protected $bulan;
    protected $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function view(): View
    {
        $awalBulan = Carbon::create(
            $this->tahun,
            $this->bulan,
            1
        )->startOfMonth();

        $akhirBulan = $awalBulan->copy()->endOfMonth();

        $akhirBulanLalu = $awalBulan->copy()->subDay();

        // 1. Ambil semua jenis oli
        $barang = DB::table('m_barang')
            ->where('id_kel_barang', 61)
            ->orderBy('nama')
            ->get();

        $barangIds = $barang->pluck('id');

        $kapal = DB::table('kapal')
            ->where('status', 'A')
            ->orderBy('nama')
            ->get();

        // Ambil gudang berdasarkan kapal
        $gudang = DB::table('t_gudang as g')
            ->join('kapal as k', 'k.id', '=', 'g.id_kapal')
            ->join('m_barang as b', 'b.id', '=', 'g.id_barang')
            ->where('g.is_delete', 0)
            ->where('k.status', 'A')
            ->where('b.id_kel_barang', 61)
            ->select(
                'g.id as id_gudang',
                'g.id_kapal',
                'g.id_barang',
                'k.nama as nama_kapal',
                'b.nama as nama_barang'
            )
            ->orderBy('k.nama')
            ->orderBy('b.nama')
            ->get();

        $gudangIds = $gudang->pluck('id_gudang');

        // 3. Ambil saldo terakhir sebelum bulan laporan
        $saldoLogs = DB::table('t_log_gudang')
            ->whereIn('id_gudang', $gudangIds)
            ->whereDate('tanggal', '<=', $akhirBulanLalu)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->unique('id_gudang')
            ->keyBy('id_gudang');

        // 4. Ambil penambahan dari detail kirim bulan laporan
        $penambahan = DB::table('t_detail_kirim as d')
            ->join('t_kirim_barang as b', 'd.id_kirim', '=', 'b.id')
            ->join('t_detail_permintaan as p', 'p.id', '=', 'd.id_detail_permintaan')
            ->whereIn('b.id_kapal', $kapal->pluck('id'))
            ->whereIn('p.id_barang', $barangIds)
            ->whereBetween('b.tanggal', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->select(
                'b.id_kapal',
                'p.id_barang',
                DB::raw('SUM(d.jumlah) as total')
            )
            ->groupBy('b.id_kapal', 'p.id_barang')
            ->get()
            ->keyBy(function ($item) {
                return $item->id_kapal . '-' . $item->id_barang;
            });

        // 5. Ambil pemakaian harian bulan laporan
        $pemakaian = DB::table('t_gudang_pemakaian')
            ->whereIn('id_gudang', $gudangIds)
            ->whereBetween('tanggal', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->select(
                'id',
                'id_gudang',
                'qty',
                'tanggal'
            )
            ->get()
            ->groupBy('id_gudang');

        // 6. Buat daftar tanggal satu bulan penuh
        $tanggalList = [];

        for (
            $tanggal = $awalBulan->copy();
            $tanggal->lte($akhirBulan);
            $tanggal->addDay()
        ) {
            $tanggalList[] = $tanggal->format('Y-m-d');
        }

        // 7. Susun data laporan per kapal dan jenis oli
        $dataKapal = [];

        foreach ($kapal as $kap) {

            $idKapal = $kap->id;
            $namaKapal = $kap->nama;

            $gudangKapal = $gudang->where('id_kapal', $idKapal);

            $dataBarang = [];

            foreach ($barang as $b) {

                $g = $gudangKapal->firstWhere('id_barang', $b->id);

                $idGudang = $g ? $g->id_gudang : null;

                // Saldo terakhir bulan sebelumnya
                $saldoAwal = 0;

                if ($idGudang && isset($saldoLogs[$idGudang])) {
                    $saldoAwal = $saldoLogs[$idGudang]->total;
                }

                // Total penambahan bulan berjalan
                $keyPenambahan = $idKapal . '-' . $b->id;

                $totalTambah = $penambahan[$keyPenambahan]->total ?? 0;

                // Pemakaian per tanggal
                $pemakaianHarian = [];
                $totalPakai = 0;

                foreach ($tanggalList as $tgl) {

                    $qty = 0;

                    if ($idGudang && isset($pemakaian[$idGudang])) {
                        $qty = $pemakaian[$idGudang]
                            ->where('tanggal', $tgl)
                            ->sum('qty');
                    }

                    $pemakaianHarian[$tgl] = $qty;
                    $totalPakai += $qty;
                }

                $saldoAkhir = $saldoAwal + $totalTambah - $totalPakai;

                $dataBarang[] = [
                    'id_barang' => $b->id,
                    'nama' => $b->nama,
                    'saldo_awal' => $saldoAwal,
                    'penambahan' => $totalTambah,
                    'pemakaian' => $pemakaianHarian,
                    'total_pakai' => $totalPakai,
                    'saldo_akhir' => $saldoAkhir,
                ];
            }

            $dataKapal[] = [
                'id' => $idKapal,
                'nama' => $namaKapal,
                'barang' => $dataBarang,
            ];
        }

        return view('export.lapoli', [
            'dataKapal' => $dataKapal,
            'tanggalList' => $tanggalList,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'namaBulan' => $awalBulan->translatedFormat('F Y'),
        ]);
    }
}
