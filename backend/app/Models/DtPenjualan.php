<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DtPenjualan extends Model
{
    const CREATED_AT = 'dpjl_create_at';
    const UPDATED_AT = 'dPJL_update_at';

    public $incrementing = false;
    protected $table = 'dt_pesanan_jual';
    protected $primaryKey = 'dpjl_id';

    protected $fillable = [
        'dpjl_id',
        'dpjl_pjl_id',
        'dpjl_prd_id',
        'dpjl_qty',
        'dpjl_harga_sblm_disc',
        'dpjl_disc',
    ];
}
