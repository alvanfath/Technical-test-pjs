<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrPenjualan extends Model
{
    const CREATED_AT = 'pjl_create_at';
    const UPDATED_AT = 'pjl_update_at';

    public $incrementing = false;
    protected $table = 'tr_pesanan_jual';
    protected $primaryKey = 'pjl_id';

    protected $fillable = [
        'pjl_id',
        'pjl_tanggal',
        'pjl_gud_id',
        'pjl_cus_id',
        'pjl_cus_is_member',
        'pjl_catatan',
        'pjl_void',
        'pjl_create_user',
    ];
}
