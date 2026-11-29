<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MesinKapal extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'm_mesin_kapal';
    protected $fillable = ['id', 'id_kapal', 'id_kel_barang', 'is_delete', 'created_by', 'created_date', 'changed_by', 'changed_date'];

    public function get_kapal()
    {
        return  $this->hasOne(Kapal::class, 'id', 'id_kapal')->first();
    }

    public function get_kel_barang()
    {
        return  $this->hasOne(KelBarang::class, 'id', 'id_kel_barang')->first();
    }

}
