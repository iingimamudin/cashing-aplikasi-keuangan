<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasMasuk extends Model
{
    protected $table = 'kas_masuk';

    protected $fillable = [
        'tanggal','keterangan','jumlah','user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
