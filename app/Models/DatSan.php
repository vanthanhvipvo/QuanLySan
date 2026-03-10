<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatSan extends Model
{
    protected $table = 'dat_san';

    protected $primaryKey = 'iddatsan';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'san_id',
        'ten_khach',
        'so_dien_thoai',
        'ngay_dat',
        'gio_bat_dau',
        'gio_ket_thuc',
        'ghi_chu',
        'trang_thai',
        'gia_tai_thoi_diem',
        'tong_tien',
    ];

    /**
     * Quan hệ sân
     */
    public function san()
    {
        return $this->belongsTo(San::class, 'san_id', 'idsan');
    }

   
    /**
     * Fix route model binding
     */
    public function getRouteKeyName()
    {
        return 'iddatsan';
    }

   
}
