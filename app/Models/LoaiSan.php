<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoaiSan extends Model
{
    use HasFactory;

    protected $table = 'loai_san';

    protected $primaryKey = 'idloaisan';

    public $incrementing = true;

    protected $keyType = 'int';

    // Nếu bảng KHÔNG có created_at / updated_at thì mở dòng này
    // public $timestamps = false;

    protected $fillable = [
        'ten_san',
        'gia',
    ];

    public function sans()
    {
        return $this->hasMany(San::class, 'idloaisan', 'idloaisan');
    }

    // 🔥 QUAN TRỌNG – FIX DỨT ĐIỂM UPDATE / DELETE
    public function getRouteKeyName()
    {
        return 'idloaisan';
    }
}
