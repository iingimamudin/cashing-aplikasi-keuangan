<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasKeluar extends Model
{
    protected $table = 'kas_keluar';

    protected $fillable = [
        'tanggal','keterangan','jumlah','user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
