@extends('main')
@section('scriptheader')
  <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('/vuexy/app-assets/vendors/css/vendors.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ url('/vuexy/app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ url('/vuexy/app-assets/vendors/css/tables/datatable/responsive.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ url('/vuexy/app-assets/vendors/css/tables/datatable/buttons.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ url('/vuexy/app-assets/vendors/css/tables/datatable/rowGroup.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ url('/vuexy/app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
    <!-- END: Vendor CSS-->
@endsection

@section('scriptfooter')
<!-- jQuery -->
<script src="{{ url('/assets/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ url('/assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- DataTables  & Plugins -->
<script src="{{ url('/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ url('/assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ url('/assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ url('/assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ url('/assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ url('/assets/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ url('/assets/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ url('/assets/plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ url('/assets/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ url('/assets/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ url('/assets/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<!-- AdminLTE App -->
<script>
    let table;
    $('#id_kapal').hide();
    $('#id_cabang').hide();
 
  $(function () {
	table = $('#table').DataTable({  
        processing: true,
        searchable: true,
        serverSide: true,
        ajax:{
            url: "/laporan/crew/data",
            type: "POST",
            data: function(d){
                d.id_perusahaan= $('#id_perusahaan').val(),
                d.status= $('#status').val(),
                d.kel= $('#kel').val(),
                d.id_kapal= $('#id_kapal').val(),
                d.id_cabang= $('#id_cabang').val(),
                d._token= "{{ csrf_token() }}"
            },
            dataSrc: "data"
        },
        columns: [
            { data: null, 
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1; 
                },
                orderable: false,
                searchable: false
            },
            { 
                data: 'nama',
                render: function(data, type, row) {
                    return `${row.nama}<br>${row.nip}`;
                }
            },
            { data: 'nik' },
            { 
                data: null,
                render: function(data, type, row) {
                    if(row.kapal) { return `${row.kapal}`; }
                    else if(row.cabang) { return `Office ${row.cabang}`; }
                    else { return `Office`; }
                }
            },
            { data: 'jabatan' },
            { 
                data: 'status_karyawan',
                render: function (data, type, row) {
                        let status = '-';

                        if (data == 'TP') status = 'PKWTT';
                        if (data == 'K') status = 'PKWT';
                        if (data == 'F') status = 'Freelance';
                        if (data == 'M') status = 'Magang';
                        if (data == 'H') status = 'Harian';
                        if (row.tgl_kontrak) {
                            status += ' (' + row.tgl_kontrak + ')';
                        }
                        return status;
                    }
            },
            { 
                data: null, 
                orderable: false, 
                searchable: false,
                render: function(data, type, row){
                    // return `
                    //     <a href="/laporan/crew/${row.id}/merge-pdf" target="_blank" class="btn btn-sm btn-success">
                    //         Buka Semua PDF
                    //     </a>
                    // `;
                    return `
                    <a href="/karyawan/pdf/${row.uid}" type ="button" target="_blank" class="btn btn-warning btn-sm me-1" id="pdf-btn">Data Profil</a>
                    <a href="/laporan/crew/${row.id}/download-zip" class="btn btn-sm btn-success"> Download Dokumen</a>`;
                }
            }
        ],
        drawCallback: function(settings) {
            feather.replace(); // supaya icon feather muncul ulang
        }
    });

    table2 = $('#table2').DataTable({  
        processing: true,
        searchable: true,
        serverSide: true,
        ajax: '{{ route('karyawan.resign') }}',
        columns: [
            { data: null, 
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1; 
                },
                orderable: false,
                searchable: false
            },
            { 
                data: 'nama',
                render: function(data, type, row) {
                    return `${row.nama}<br>${row.nip}`;
                }
            },
            { data: 'nik' },
            { data: 'tgl_resign',
                    render: function(data) {
                        if (!data) return '';
                        let parts = data.split(' ')[0].split('-'); 
                        return parts[2] + '-' + parts[1] + '-' + parts[0]; 
                    }
                },
            { data: 'alasan' },
            { 
                data: null, 
                orderable: false, 
                searchable: false,
                render: function (data, type, row) {
                    return `
                        <a type="button" href="/karyawan/profil/${row.uid}" class="btn btn-success btn-sm">Profil</a>
                    `;
                }
            }
        ],
        drawCallback: function(settings) {
            feather.replace(); // supaya icon feather muncul ulang
        }
    });
  });

    $(document).on('change', '#kel', function() {
        let kel = $(this).val();
        if(kel==1){
            $('#id_kapal').show();
            $('#id_cabang').hide();
            $("#id_cabang").val("");
            table.ajax.reload();
        } else {
            $('#id_kapal').hide();
            $("#id_kapal").val("");
            $('#id_cabang').show();
            table.ajax.reload();
        }
    })

    $(document).on('change', '#status', function() {
        table.ajax.reload();
    })

    $(document).on('change', '#id_perusahaan', function() {
        var perusahaanID = $(this).val();
        if (perusahaanID) {
            $.ajax({
                url: '/get-kapal/' + perusahaanID,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    $('#id_kapal').empty().append('<option value="">Semua</option>');           
                    $.each(data, function(key, value) {
                        $('#id_kapal').append('<option value="'+ value.id +'">'+ value.nama +'</option>');
                    });
                    table.ajax.reload();
                }
            });
        } else {
            $('#id_kapal').empty().append('<option value="">Tidak ada data</option>');
            table.ajax.reload();
        }
    });
    
    $('#id_kapal').on('change', function () {
         table.ajax.reload();
    });

    $('#id_cabang').on('change', function () {
         table.ajax.reload();
    });

    $(document).on('click', '#download', function() {
        $.ajax({
            url: "/karyawan/export",
            method: "POST",
            xhrFields: { responseType: 'blob' },
            data: {
                id_perusahaan: $('#id_perusahaan').val(),
                id_kapal: $('#id_kapal').val(),
                _token: "{{ csrf_token() }}"
            },
            success: function(data){
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(data);
                link.download = "data_karyawan.xlsx";
                link.click();
            }
        })
    });
</script>
@endsection
@section('content')
<section id="complex-header-datatable">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="aktif-tab" data-bs-toggle="tab" href="#aktif" aria-controls="aktif" role="tab" aria-selected="true"><i data-feather="user"></i>Crew Aktif</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="resign-tab" data-bs-toggle="tab" href="#resign" aria-controls="resign" role="tab" aria-selected="true"><i data-feather="user-x"></i>Crew Resign</a>
                        </li>
                    </ul>
                    <!-- <form action="/karyawan/export" method="POST" enctype="multipart/form-data">
                    @csrf -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="aktif" aria-labelledby="aktif-tab" role="tabpanel">
                            <div class="card-header border-bottom">
                                <div class="col-sm-12"><h4 class="card-title">Daftar Karyawan</h4></div>
                                @if(Session::get('previllage')!=3)
                                <div class="col-sm-2">
                                    <select name="kel" id="kel" class="form-control">
                                        <option value="0">Pilih</option>
                                        <option value="1">Laut</option>
                                        <option value="2">Darat</option>
                                    </select>
                                </div>
                                @endif
                                <div class="col-sm-2">
                                    <select name="id_kapal" id="id_kapal" class="form-control kapal">
                                        <option value="">Pilih Kapal</option>
                                        @foreach($kapal as $k)
                                            <option value="{{$k->id}}">{{$k->nama}}</option>
                                        @endforeach
                                    </select>
                                    <select name="id_cabang" id="id_cabang" class="form-control">
                                        <option value="">Pilih Cabang</option>
                                        @foreach($cabang as $c)
                                        <option value="{{$c->id}}">{{$c->cabang}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-2">
                                    <select name="id_perusahaan" id="id_perusahaan" class="form-control perusahaan">
                                        <option value="">Semua</option>
                                        @foreach($perusahaan as $p)
                                            <option value="{{$p->id}}">{{$p->nama}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-2">
                                    <select name="status" id="status"  class="form-control" required>
                                        <option value="">Pilih Status</option>
                                        <option value="TP">PKWTT</option>
                                        <option value="K">PKWT</option>
                                        <option value="F">Freelance</option>
                                        <option value="M">Magang</option>
                                        <option value="H">Harian</option>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" class="btn btn-warning btn-sm" id="download"><i data-feather='download'></i> Unduh Data</button>
                                </div>
                            </div>
                            <!-- </form> -->
                            <div class="card-body">
                                <table id="table" class="table table-bordered table-striped" width="100%">
                                    <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama</th>
                                        <th>NIK</th>
                                        <th>Penempatan</th>
                                        <th>Jabatan</th>
                                        <th>Status</th>
                                        <th>Dokumen</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane" id="resign" aria-labelledby="resign-tab" role="tabpanel">
                            <div class="card-body">
                                <table id="table2" class="table table-bordered table-striped" width="100%">
                                    <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama</th>
                                        <th>NIK</th>
                                        <th>Tgl Nonaktif</th>
                                        <th>Alasan</th>
                                        <th>Dokumen</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
@endsection