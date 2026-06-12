<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';

    protected $fillable = [
        'nama_mapel',
        'id_guru'
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }
}