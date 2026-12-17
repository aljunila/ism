<?php

namespace App\Http\Controllers\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Kapal;
use App\Models\LogGudang;
use App\Models\Barang;
use App\Models\KelBarang;
use App\Models\Gudang;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Str;
use Session;
use DB;
use App\Support\RoleContext;
use Carbon\Carbon;
use App\Exports\LapOliExport;
use App\Exports\LapyearOliExport;
use Maatwebsite\Excel\Facades\Excel;

class LapOliController extends Controller
{
    public function laporan()
    {
        $data['active'] = "lapoli";
        if(Session::get('previllage')==2) {
            $data['kapal'] = Kapal::where('status', 'A')->where('pemilik', Session::get('id_perusahaan'))->get(); 
        } else if(Session::get('previllage')==3) {
          $data['kapal'] = Kapal::where('status', 'A')->where('id', Session::get('id_kapal'))->get(); 
        } else if(Session::get('previllage')==6) {
            $data['kapal'] = Kapal::where('status', 'A')->where('id_cabang', Session::get('id_cabang'))->get(); 
        } else {
            $data['kapal'] = Kapal::where('status', 'A')->get();  
        }
        return view('laporan.oli.index', $data);
    }

    public function datalaporan(Request $request)
    {
        $roleJenis = Session::get('previllage');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $start_month = $request->input('start_month');
        $start_year = $request->input('start_year');
        $id_perusahaan = ($roleJenis == 2) ? Session::get('id_perusahaan') : null;
        $id_kapal = ($roleJenis == 3) ? Session::get('id_kapal') : $request->input('id_kapal');
        $query = DB::table('t_gudang_pemakaian as p')
                ->join('t_gudang as g', 'p.id_gudang', '=', 'g.id')
                ->join('m_barang as b', 'g.id_barang', '=', 'b.id')
                ->join('kapal as k', 'k.id', '=', 'g.id_kapal')
                ->select('p.id', 'p.qty', 'p.tanggal', 'p.keterangan','b.nama as barang', 'k.nama as kapal')
                ->where('b.id_kel_barang', 61)
                ->when($id_kapal, function($query, $id_kapal) {
                    return $query->where('g.id_kapal', $id_kapal);
                })
                ->when($start_date, function($query, $start_date) {
                    return $query->where('p.tanggal', '>=', $start_date);
                })
                ->when($end_date, function($query, $end_date) {
                    return $query->where('p.tanggal', '<=', $end_date);
                })
                ->when($start_month, function ($query, $start_month) {
                    return $query->whereRaw(
                        "DATE_FORMAT(p.tanggal, '%Y-%m') = ?",
                        [$start_month]
                    );
                })
                ->when($start_year, function ($query, $start_year) {
                    return $query->whereYear('p.tanggal', $start_year);
                })
                
                ->orderByDesc('p.tanggal')
                ->orderByDesc('p.id');
        if ((int) $roleJenis === 2) {
            $query->whereIn('g.id_kapal', Kapal::where('pemilik', Session::get('id_perusahaan'))->pluck('id'));
        } else if ((int) $roleJenis === 3) {
            $query->whereIn('g.id_kapal', Kapal::where('id', Session::get('id_kapal'))->pluck('id'));
        } else if ((int) $roleJenis === 6) {
            $query->whereIn('g.id_kapal', Kapal::where('id_cabang', Session::get('id_cabang'))->pluck('id'));
        };

        return DataTables::of($query)
            ->addIndexColumn()
           ->make(true);
    }


    public function export(Request $request)
    {
        $id= $request->input('id_kapal');
        $start = $request->input('start_date');
        $end = $request->input('end_date');
        $smonth = $request->input('start_month');
        $year = $request->input('start_year');
        $filter = $request->input('filter');
        if ($filter==3) {
            return Excel::download(new LapyearOliExport($id, $year), 'lap_oli.xlsx');
        } else {
            return Excel::download(new LapOliExport($id, $start, $end, $smonth, $year), 'lap_oli.xlsx');
        }
    }

    public function exportOli(Request $request)
    {
        $request->validate([
            'start_month' => 'required|date_format:Y-m',
        ]);

        $periode = Carbon::createFromFormat('!Y-m', $request->start_month);

        $bulan = $periode->month;
        $tahun = $periode->year;

        $namaFile = 'Laporan_Oli_' . $tahun . '_' .
            str_pad($bulan, 2, '0', STR_PAD_LEFT) . '.xlsx';

        return Excel::download(
            new LapOliExport($bulan, $tahun),
            $namaFile
        );
    }
}
