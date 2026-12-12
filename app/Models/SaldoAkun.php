<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SaldoAkun extends Model
{
    protected $table = 'saldo_akun';
    protected $primaryKey = 'id_saldo';
    public $timestamps = false;
    protected $guarded = [];
}
