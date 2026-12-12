<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailJurnal extends Model
{
    protected $table = 'detail_jurnal';
    protected $primaryKey = 'id_detail_jurnal';
    public $timestamps = false;
    protected $guarded = [];
}
