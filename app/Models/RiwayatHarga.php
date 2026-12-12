<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RiwayatHarga extends Model
{
    protected $table = 'riwayat_harga';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;
    protected $guarded = [];
}
