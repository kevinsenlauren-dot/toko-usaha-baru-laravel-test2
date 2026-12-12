<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailBarangMasuk extends Model
{
    protected $table = 'detail_barang_masuk';
    protected $primaryKey = 'id_detail_masuk';
    public $timestamps = false;
    protected $guarded = [];
}
