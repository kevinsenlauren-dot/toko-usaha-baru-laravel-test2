<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailStok extends Model
{
    protected $table = 'detail_stok';
    protected $primaryKey = 'id_detail_stok';
    public $timestamps = false;
    protected $guarded = [];
}
