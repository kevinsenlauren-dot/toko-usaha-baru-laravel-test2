<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LogOpname extends Model
{
    protected $table = 'log_opname';
    protected $primaryKey = 'id_opname';
    public $timestamps = false;
    protected $guarded = [];
}
