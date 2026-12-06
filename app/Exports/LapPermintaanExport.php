<?php

namespace App\Exports;

use App\Models\Permintaan;
use App\Models\DetailPermintaan;
use App\Models\Barang;
use App\Models\KelBarang;
use App\Models\Kapal;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use DB;

class LapPermintaanExport implements FromView
{
    protected $id;
    protected $start;
    protected $end;
    protected $flow;

    public function __construct($id, $start, $end, $flow)
    {
        $this->id = $id;
        $this->start = $start;
        $this->end = $end;
        $this->flow = $flow;
    }

   public function view(): View
    {
        $data = DB::table('t_detail_permintaan as a')
                        ->leftJoin('t_permintaan_barang as b', 'a.id_permintaan', '=', 'b.id')
                        ->leftJoin('m_barang as c', 'a.id_barang', '=', 'c.id')
                        ->leftJoin('kapal as d', 'b.id_kapal', '=', 'd.id')
                        ->leftJoin('t_detail_kirim as e', 'e.id_detail_permintaan', '=', 'a.id')
                        ->leftJoin('t_kirim_barang as f', 'f.id', '=', 'e.id_kirim')
                        ->leftJoin('t_purchasing_barang as g', 'g.id_detail_permintaan', '=', 'a.id')
                        ->leftJoin('t_po_barang as h', 'h.id_detail_permintaan', '=', 'a.id')   
                        ->select('a.*', 'b.bagian', 'b.nomor', 'b.tanggal', 'c.nama as barang', 'c.kode', 'd.nama as kapal', 'e.jumlah as jml_kirim', 'f.tanggal as tgl_kirim',
                                DB::raw('COALESCE(g.amount, h.amount, 0) as amount'),
                                DB::raw('COALESCE(g.price, h.price, 0) as price'),
                                DB::raw('COALESCE(g.jumlah, h.jumlah, 0) as jml_beli'))
                        ->where('a.is_delete', 0)
                        ->when($this->start, function ($query, $start) {
                            return $query->whereDate('b.tanggal', '>=', $start);
                        })
                        ->when($this->end, function ($query, $end) {
                            return $query->whereDate('b.tanggal', '<=', $end);
                        })
                        ->when($this->id, function ($query, $id) {
                            return $query->where('b.id_kapal', $id);
                        })
                        ->when($this->flow, function ($query, $flow) {
                            return $query->where('a.flow_stage', $flow);
                        })
                        ->get();

        return view('export.lappermintaan',compact('data'));
    }
}
