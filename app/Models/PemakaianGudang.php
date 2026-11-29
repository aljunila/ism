<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
Use Carbon\Carbon;

class PemakaianGudang extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 't_gudang_pemakaian';
    protected $fillable = ['id', 'id_gudang', 'qty', 'tanggal', 'keterangan', 'created_by', 'created_date'];

    public function get_gudang()
    {
        return  $this->hasOne(Gudang::class, 'id', 'id_gudang')->first();
    }
}
