<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class San extends Model
{
    use HasFactory;

    protected $table = 'san_bong';
    protected $primaryKey = 'idsan';

    protected $fillable = [
        'ten_san',
        'mo_ta',
        'hinh_anh',
        'trang_thai',
        'idloaisan',
    ];

    public function loaiSan()
    {
        return $this->belongsTo(LoaiSan::class, 'idloaisan', 'idloaisan');
    }

    public function datSans()
    {
        return $this->hasMany(DatSan::class, 'san_id', 'idsan');
    }
}
